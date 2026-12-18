<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pillar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PillarController extends Controller
{
    public function index()
    {
        return redirect()->route('admin.dashboard');
    }

    public function store(Request $request)
    {
        $validated = $this->validatePillar($request);

        DB::transaction(function () use ($request, $validated) {
            $pillar = Pillar::create($validated);

            $this->storeMedia($request, $pillar);

            $this->syncLegacyMediaFields($pillar);
        });

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Pillar created successfully.');
    }

    public function update(Request $request, Pillar $pillar)
    {
        $validated = $this->validatePillar($request, $pillar);

        $filesToDelete = [];

        DB::transaction(function () use (
            $request,
            $pillar,
            $validated,
            &$filesToDelete
        ) {
            $pillar->update($validated);

            // Delete selected existing media.
            $mediaIds = $request->input('delete_media', []);

            if (!empty($mediaIds)) {
                $mediaToDelete = $pillar->media()
                    ->whereIn('id', $mediaIds)
                    ->get();

                foreach ($mediaToDelete as $media) {
                    if ($media->file_path) {
                        $filesToDelete[] = $media->file_path;
                    }

                    $media->delete();
                }
            }

            // Add newly uploaded media.
            $this->storeMedia($request, $pillar);

            // Keep old fields synchronized.
            $this->syncLegacyMediaFields($pillar);
        });

        foreach (array_unique($filesToDelete) as $file) {
            Storage::disk('public')->delete($file);
        }

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Pillar updated successfully.');
    }

    public function destroy(Pillar $pillar)
    {
        $filesToDelete = $pillar->media()
            ->whereNotNull('file_path')
            ->pluck('file_path')
            ->toArray();

        // Include legacy references as a safety measure.
        if ($pillar->cover_image) {
            $filesToDelete[] = $pillar->cover_image;
        }

        if ($pillar->video_path) {
            $filesToDelete[] = $pillar->video_path;
        }

        DB::transaction(function () use ($pillar) {
            $pillar->delete();
        });

        foreach (array_unique($filesToDelete) as $file) {
            Storage::disk('public')->delete($file);
        }

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Pillar deleted successfully.');
    }

    private function storeMedia(Request $request, Pillar $pillar): void
    {
        $sortOrder = (int) $pillar->media()->max('sort_order') + 1;

        // Multiple uploaded images and videos.
        if ($request->hasFile('media_files')) {
            foreach ($request->file('media_files') as $file) {
                $isImage = str_starts_with($file->getMimeType(), 'image/');

                $path = $file->store(
                    $isImage ? 'pillars' : 'pillars/videos',
                    'public'
                );

                $pillar->media()->create([
                    'type' => $isImage ? 'image' : 'video',
                    'file_path' => $path,
                    'sort_order' => $sortOrder++,
                ]);
            }
        }

        // Multiple video URLs.
        foreach ($request->input('media_urls', []) as $url) {
            if (filled($url)) {
                $pillar->media()->create([
                    'type' => 'video',
                    'video_url' => trim($url),
                    'sort_order' => $sortOrder++,
                ]);
            }
        }

        // Compatibility with the old single-image field.
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('pillars', 'public');

            $pillar->media()->create([
                'type' => 'image',
                'file_path' => $path,
                'sort_order' => $sortOrder++,
            ]);
        }

        // Compatibility with the old single-video field.
        if ($request->hasFile('video')) {
            $path = $request->file('video')->store(
                'pillars/videos',
                'public'
            );

            $pillar->media()->create([
                'type' => 'video',
                'file_path' => $path,
                'sort_order' => $sortOrder++,
            ]);
        }

        if ($request->filled('video_url')) {
            $pillar->media()->create([
                'type' => 'video',
                'video_url' => trim($request->input('video_url')),
                'sort_order' => $sortOrder++,
            ]);
        }
    }

    private function syncLegacyMediaFields(Pillar $pillar): void
    {
        $media = $pillar->media()->get();

        $firstImage = $media->firstWhere('type', 'image');

        $firstVideo = $media->firstWhere('type', 'video');

        $pillar->update([
            'cover_image' => $firstImage?->file_path,
            'video_path' => $firstVideo?->file_path,
            'video_url' => $firstVideo?->video_url,
        ]);
    }

    private function validatePillar(Request $request, ?Pillar $pillar = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:100'],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],

            // Multiple media.
            'media_files' => ['nullable', 'array'],
            'media_files.*' => [
                'file',
                'mimes:jpg,jpeg,png,webp,mp4,webm,mov,avi',
                'max:51200',
            ],

            'media_urls' => ['nullable', 'array'],
            'media_urls.*' => ['nullable', 'url', 'max:2048'],

            'delete_media' => ['nullable', 'array'],
            'delete_media.*' => ['integer'],

            // Old fields kept for compatibility.
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'video' => [
                'nullable',
                'file',
                'mimes:mp4,webm,mov,avi',
                'max:51200',
            ],
            'video_url' => ['nullable', 'url', 'max:2048'],

            'activities' => ['nullable', 'string'],
            'achievements' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        unset(
            $validated['media_files'],
            $validated['media_urls'],
            $validated['delete_media'],
            $validated['image'],
            $validated['video']
        );

        // New pillars are active by default.
        // Existing pillars retain their current status if no status is submitted.
        $validated['is_active'] = $request->has('is_active')
            ? $request->boolean('is_active')
            : ($pillar?->is_active ?? true);
                return $validated;
    }
}
