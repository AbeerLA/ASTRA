<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourismDestination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TourismDestinationController extends Controller
{
    public function index()
    {
        $destinations = TourismDestination::with('media')
            ->orderBy('sort_order')
            ->get();

        return view('admin.tourism-destinations.index', compact('destinations'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateDestination($request);

        unset(
            $validated['image'],
            $validated['video'],
            $validated['video_url'],
            $validated['media_files'],
            $validated['media_urls']
        );

        $validated['is_active'] = true;

        DB::transaction(function () use ($request, $validated) {
            $destination = TourismDestination::create($validated);

            $this->storeMedia($request, $destination);

            $this->syncLegacyMediaFields($destination);
        });

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Tourism destination created successfully.');
    }

    public function update(Request $request, TourismDestination $tourismDestination)
    {
        $validated = $this->validateDestination($request);

        unset(
            $validated['image'],
            $validated['video'],
            $validated['video_url'],
            $validated['media_files'],
            $validated['media_urls'],
            $validated['delete_media']
        );

        $validated['is_active'] = true;

        $filesToDelete = [];

        DB::transaction(function () use (
            $request,
            $tourismDestination,
            $validated,
            &$filesToDelete
        ) {
            $tourismDestination->update($validated);

            // Remove selected gallery items.
            $deleteIds = $request->input('delete_media', []);

            if (!empty($deleteIds)) {
                $mediaItems = $tourismDestination->media()
                    ->whereIn('id', $deleteIds)
                    ->get();

                foreach ($mediaItems as $media) {
                    if ($media->file_path) {
                        $filesToDelete[] = $media->file_path;
                    }

                    $media->delete();
                }
            }

            $this->storeMedia($request, $tourismDestination);

            $this->syncLegacyMediaFields($tourismDestination);
        });

        foreach (array_unique($filesToDelete) as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Tourism destination updated successfully.');
    }

    public function destroy(TourismDestination $tourismDestination)
    {
        $filesToDelete = $tourismDestination->media()
            ->whereNotNull('file_path')
            ->pluck('file_path')
            ->toArray();

        if ($tourismDestination->cover_image) {
            $filesToDelete[] = $tourismDestination->cover_image;
        }

        if ($tourismDestination->video_path) {
            $filesToDelete[] = $tourismDestination->video_path;
        }

        $tourismDestination->delete();

        foreach (array_unique($filesToDelete) as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Tourism destination deleted successfully.');
    }

    private function validateDestination(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:150',
            'category' => 'nullable|string|max:100',
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',

            // Existing single-image input.
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            // Existing single-video inputs.
            'video' => 'nullable|file|mimes:mp4,webm,mov,avi|max:51200',
            'video_url' => 'nullable|url|max:2048',

            // New multiple-media inputs.
            'media_files' => 'nullable|array',
            'media_files.*' => 'file|mimes:jpg,jpeg,png,webp,mp4,webm,mov,avi|max:51200',

            'media_urls' => 'nullable|array',
            'media_urls.*' => 'nullable|url|max:2048',

            // Selected existing media to remove.
            'delete_media' => 'nullable|array',
            'delete_media.*' => 'integer',

            'address' => 'nullable|string|max:255',
            'maps_url' => 'nullable|url|max:255',
            'opening_hours' => 'nullable|string|max:255',
            'entrance_fee' => 'nullable|numeric|min:0',
            'price_per_person' => 'required|numeric|min:0',
            'booking_contact' => 'required|url|max:2048',
            'sort_order' => 'nullable|integer|min:0',
        ]);
    }

    private function storeMedia(Request $request, TourismDestination $destination): void
    {
        $sortOrder = (int) $destination->media()->max('sort_order') + 1;

        // New multiple file uploads.
        foreach ($request->file('media_files', []) as $file) {
            $isImage = str_starts_with($file->getMimeType(), 'image/');

            $folder = $isImage
                ? 'tourism-destinations'
                : 'tourism-destinations/videos';

            $path = $file->store($folder, 'public');

            $destination->media()->create([
                'type' => $isImage ? 'image' : 'video',
                'file_path' => $path,
                'sort_order' => $sortOrder++,
            ]);
        }

        // New multiple video URLs.
        foreach ($request->input('media_urls', []) as $url) {
            if (blank($url)) {
                continue;
            }

            $destination->media()->create([
                'type' => 'video',
                'video_url' => $url,
                'sort_order' => $sortOrder++,
            ]);
        }

        // Backward compatibility: existing single image input.
        if ($request->hasFile('image')) {
            $path = $request->file('image')
                ->store('tourism-destinations', 'public');

            $destination->media()->create([
                'type' => 'image',
                'file_path' => $path,
                'sort_order' => $sortOrder++,
            ]);
        }

        // Backward compatibility: existing single video upload.
        if ($request->hasFile('video')) {
            $path = $request->file('video')
                ->store('tourism-destinations/videos', 'public');

            $destination->media()->create([
                'type' => 'video',
                'file_path' => $path,
                'sort_order' => $sortOrder++,
            ]);
        }

        // Backward compatibility: existing single video URL.
        if ($request->filled('video_url')) {
            $destination->media()->create([
                'type' => 'video',
                'video_url' => $request->input('video_url'),
                'sort_order' => $sortOrder++,
            ]);
        }
    }

    private function syncLegacyMediaFields(TourismDestination $destination): void
    {
        $media = $destination->media()->get();

        $destination->cover_image = $media
            ->first(fn ($item) => $item->type === 'image' && $item->file_path)
            ?->file_path;

        $destination->video_path = $media
            ->first(fn ($item) => $item->type === 'video' && $item->file_path)
            ?->file_path;

        $destination->video_url = $media
            ->first(fn ($item) => $item->type === 'video' && $item->video_url)
            ?->video_url;

        $destination->save();
    }
}