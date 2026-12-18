<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AboutSectionController extends Controller
{
    public function update(Request $request)
    {
        // 1. Validate text fields and media
        $validated = $request->validate([

            'media' => ['nullable', 'array'],
            'media.*' => [
                'file',
                'mimes:jpg,jpeg,png,webp,mp4,webm,mov,avi',
                'max:51200',
            ],

            'delete_media_ids' => ['nullable', 'array'],
            'delete_media_ids.*' => [
                'integer',
                'exists:about_media,id',
            ],

            'badge_text' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],

            'vision_title' => ['nullable', 'string', 'max:255'],
            'vision_content' => ['nullable', 'string', 'max:10000'],

            'mission_title' => ['nullable', 'string', 'max:255'],
            'mission_content' => ['nullable', 'string', 'max:10000'],
        ]);

        // 2. Check image size (maximum 5MB)
        if ($request->hasFile('media')) {

            foreach ($request->file('media') as $file) {

                $extension = strtolower($file->getClientOriginalExtension());

                $imageExtensions = ['jpg', 'jpeg', 'png', 'webp'];

                if (
                    in_array($extension, $imageExtensions) &&
                    $file->getSize() > 5120 * 1024
                ) {
                    throw ValidationException::withMessages([
                        'media' => 'Each image must not exceed 5MB.',
                    ]);
                }
            }
        }

        $newFiles = [];
        $filesToDelete = [];

        try {

            DB::transaction(function () use (
                $request,
                $validated,
                &$newFiles,
                &$filesToDelete
            ) {

                // 3. Get or create About section
                $aboutSection = AboutSection::first() ?? new AboutSection();

                $aboutSection->fill([
                    'badge_text' => $validated['badge_text'] ?? null,
                    'title' => $validated['title'] ?? null,
                    'description' => $validated['description'] ?? null,

                    'vision_title' => $validated['vision_title'] ?? null,
                    'vision_content' => $validated['vision_content'] ?? null,

                    'mission_title' => $validated['mission_title'] ?? null,
                    'mission_content' => $validated['mission_content'] ?? null,
                ]);

                $aboutSection->save();

                // 4. Delete selected existing media
                $deleteIds = $validated['delete_media_ids'] ?? [];

                if (!empty($deleteIds)) {

                    $mediaToDelete = $aboutSection->media()
                        ->whereIn('id', $deleteIds)
                        ->get();

                    foreach ($mediaToDelete as $media) {

                        if ($media->file_path) {
                            $filesToDelete[] = $media->file_path;
                        }

                        $media->delete();
                    }
                }

                // 5. Upload new media files
                if ($request->hasFile('media')) {

                    $nextOrder = (int) $aboutSection->media()
                        ->max('sort_order') + 1;

                    foreach ($request->file('media') as $file) {

                        $extension = strtolower(
                            $file->getClientOriginalExtension()
                        );

                        $imageExtensions = ['jpg', 'jpeg', 'png', 'webp'];

                        $type = in_array($extension, $imageExtensions)
                            ? 'image'
                            : 'video';

                        $folder = $type === 'image'
                            ? 'about'
                            : 'about/videos';

                        $path = $file->store($folder, 'public');

                        if (!$path) {
                            throw new \RuntimeException(
                                'Failed to upload About media.'
                            );
                        }

                        $newFiles[] = $path;

                        $aboutSection->media()->create([
                            'type' => $type,
                            'file_path' => $path,
                            'video_url' => null,
                            'sort_order' => $nextOrder++,
                        ]);
                    }
                }
            });

        } catch (\Throwable $exception) {

            // Remove newly uploaded files if saving fails
            foreach ($newFiles as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        // 6. Delete old physical files after successful database update
        foreach ($filesToDelete as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'About section updated successfully.');
    }
}