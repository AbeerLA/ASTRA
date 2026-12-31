<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FacilityController extends Controller
{
    public function index()
    {
        return redirect()->route('admin.dashboard');
    }

    public function store(Request $request)
    {
        $validated = $this->validateFacility($request);

        $validated['slug'] = $this->uniqueSlug($validated['name']);

        $facility = DB::transaction(function () use ($request, $validated) {
            $facility = Facility::create($validated);

            $this->storeMedia($request, $facility);

            $this->syncLegacyMediaFields($facility);

            return $facility;
        });

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Facility created successfully.');
    }

    public function update(Request $request, Facility $facility)
    {
        $validated = $this->validateFacility($request);

        if ($facility->name !== $validated['name']) {
            $validated['slug'] = $this->uniqueSlug(
                $validated['name'],
                $facility->id
            );
        }

        $filesToDelete = [];

        DB::transaction(function () use (
            $request,
            $facility,
            $validated,
            &$filesToDelete
        ) {
            $facility->update($validated);

            // Remove selected existing media.
            $mediaIds = $request->input('delete_media', []);

            if (!empty($mediaIds)) {
                $mediaToDelete = $facility->media()
                    ->whereIn('id', $mediaIds)
                    ->get();

                foreach ($mediaToDelete as $media) {
                    if ($media->file_path) {
                        $filesToDelete[] = $media->file_path;
                    }

                    $media->delete();
                }
            }

            // Add newly uploaded files and video URLs.
            $this->storeMedia($request, $facility);

            $this->syncLegacyMediaFields($facility);
        });

        foreach (array_unique($filesToDelete) as $file) {
            Storage::disk('public')->delete($file);
        }

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Facility updated successfully.');
    }

    public function destroy(Facility $facility)
    {
        $filesToDelete = $facility->media()
            ->whereNotNull('file_path')
            ->pluck('file_path')
            ->toArray();

        // Include legacy file references as a safety measure.
        if ($facility->image_path) {
            $filesToDelete[] = $facility->image_path;
        }

        if ($facility->video_path) {
            $filesToDelete[] = $facility->video_path;
        }

        DB::transaction(function () use ($facility) {
            $facility->delete();
        });

        foreach (array_unique($filesToDelete) as $file) {
            Storage::disk('public')->delete($file);
        }

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Facility deleted successfully.');
    }

    private function storeMedia(Request $request, Facility $facility): void
    {
        $sortOrder = (int) $facility->media()->max('sort_order') + 1;

        // Support multiple uploaded images and videos.
        if ($request->hasFile('media_files')) {
            foreach ($request->file('media_files') as $file) {
                $isImage = str_starts_with($file->getMimeType(), 'image/');

                $path = $file->store(
                    $isImage ? 'facilities' : 'facilities/videos',
                    'public'
                );

                $facility->media()->create([
                    'type' => $isImage ? 'image' : 'video',
                    'file_path' => $path,
                    'sort_order' => $sortOrder++,
                ]);
            }
        }

        // Support multiple video URLs.
        foreach ($request->input('media_urls', []) as $url) {
            if (filled($url)) {
                $facility->media()->create([
                    'type' => 'video',
                    'video_url' => trim($url),
                    'sort_order' => $sortOrder++,
                ]);
            }
        }

        // Temporary compatibility with the old single-image field.
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('facilities', 'public');

            $facility->media()->create([
                'type' => 'image',
                'file_path' => $path,
                'sort_order' => $sortOrder++,
            ]);
        }

        // Temporary compatibility with the old single-video field.
        if ($request->hasFile('video')) {
            $path = $request->file('video')->store('facilities/videos', 'public');

            $facility->media()->create([
                'type' => 'video',
                'file_path' => $path,
                'sort_order' => $sortOrder++,
            ]);
        }

        if ($request->filled('video_url')) {
            $facility->media()->create([
                'type' => 'video',
                'video_url' => trim($request->input('video_url')),
                'sort_order' => $sortOrder++,
            ]);
        }
    }

    private function syncLegacyMediaFields(Facility $facility): void
    {
        $media = $facility->media()->get();

        $firstImage = $media->firstWhere('type', 'image');

        $firstVideo = $media->firstWhere('type', 'video');

        $facility->update([
            'image_path' => $firstImage?->file_path,
            'video_path' => $firstVideo?->file_path,
            'video_url' => $firstVideo?->video_url,
        ]);
    }

private function validateFacility(Request $request): array
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:150'],
        'category' => ['nullable', 'string', 'max:100'],
        'short_description' => ['nullable', 'string', 'max:255'],
        'description' => ['nullable', 'string'],

        // Multiple media fields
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

        // Old fields kept for compatibility
        'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        'video' => ['nullable', 'file', 'mimes:mp4,webm,mov,avi', 'max:51200'],
        'video_url' => ['nullable', 'url', 'max:2048'],

        'address' => ['nullable', 'string', 'max:255'],
        'operating_hours' => ['nullable', 'string', 'max:255'],
        'contact' => ['nullable', 'string', 'max:255'],
        'sort_order' => ['nullable', 'integer', 'min:0'],
    ]);

    unset(
        $validated['media_files'],
        $validated['media_urls'],
        $validated['delete_media'],
        $validated['image'],
        $validated['video']
    );

    // Always visible
    $validated['is_active'] = true;

    return $validated;
}
private function uniqueSlug(string $name, ?int $ignoreId = null): string
{
    $baseSlug = Str::slug($name) ?: 'facility';

    $slug = $baseSlug;
    $counter = 2;

    while (
        Facility::where('slug', $slug)
            ->when(
                $ignoreId !== null,
                fn ($query) => $query->where('id', '!=', $ignoreId)
            )
            ->exists()
    ) {
        $slug = $baseSlug . '-' . $counter;
        $counter++;
    }

    return $slug;
}
}