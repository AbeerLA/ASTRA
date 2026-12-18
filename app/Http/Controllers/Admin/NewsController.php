<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index()
    {
        return redirect()->route('admin.dashboard');
    }

    public function store(Request $request)
    {
        $validated = $this->validateNews($request);

        $validated['slug'] = $validated['slug']
            ?: Str::slug($validated['title']);

        unset(
            $validated['image'],
            $validated['video'],
            $validated['video_url'],
            $validated['media_files'],
            $validated['media_urls']
        );

        DB::transaction(function () use ($request, $validated) {
            $news = News::create($validated);

            $this->storeMedia($request, $news);

            $this->syncLegacyMediaFields($news);
        });

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'News article created successfully.');
    }

    public function update(Request $request, News $news)
    {
        $validated = $this->validateNews($request, $news);

        $validated['slug'] = $validated['slug']
            ?: Str::slug($validated['title']);

        unset(
            $validated['image'],
            $validated['video'],
            $validated['video_url'],
            $validated['media_files'],
            $validated['media_urls'],
            $validated['delete_media']
        );

        $filesToDelete = [];

        DB::transaction(function () use (
            $request,
            $news,
            $validated,
            &$filesToDelete
        ) {
            $news->update($validated);

            // Delete selected gallery items.
            $deleteIds = $request->input('delete_media', []);

            if (!empty($deleteIds)) {
                $mediaItems = $news->media()
                    ->whereIn('id', $deleteIds)
                    ->get();

                foreach ($mediaItems as $media) {
                    if ($media->file_path) {
                        $filesToDelete[] = $media->file_path;
                    }

                    $media->delete();
                }
            }

            $this->storeMedia($request, $news);

            $this->syncLegacyMediaFields($news);
        });

        foreach (array_unique($filesToDelete) as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'News article updated successfully.');
    }

    public function destroy(News $news)
    {
        $filesToDelete = $news->media()
            ->whereNotNull('file_path')
            ->pluck('file_path')
            ->toArray();

        if ($news->featured_image) {
            $filesToDelete[] = $news->featured_image;
        }

        if ($news->video_path) {
            $filesToDelete[] = $news->video_path;
        }

        $news->delete();

        foreach (array_unique($filesToDelete) as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'News article deleted successfully.');
    }

    private function validateNews(Request $request, ?News $news = null): array
    {
        $slugRule = 'nullable|string|max:200|unique:news,slug';

        if ($news) {
            $slugRule .= ',' . $news->id;
        }

        return $request->validate([
            'title' => 'required|string|max:200',
            'slug' => $slugRule,
            'category' => 'nullable|string|max:100',
            'excerpt' => 'nullable|string|max:255',
            'content' => 'required|string',

            // Existing single-media fields.
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'video' => 'nullable|file|mimes:mp4,webm,mov,avi|max:51200',
            'video_url' => 'nullable|url|max:2048',

            // Multiple gallery uploads.
            'media_files' => 'nullable|array',
            'media_files.*' => 'file|mimes:jpg,jpeg,png,webp,mp4,webm,mov,avi|max:51200',

            'media_urls' => 'nullable|array',
            'media_urls.*' => 'nullable|url|max:2048',

            // Existing gallery items selected for deletion.
            'delete_media' => 'nullable|array',
            'delete_media.*' => 'integer',

            'author' => 'nullable|string|max:255',
            'published_at' => 'nullable|date',
            'status' => 'required|in:draft,published,scheduled',
        ]);
    }

    private function storeMedia(Request $request, News $news): void
    {
        $sortOrder = (int) $news->media()->max('sort_order') + 1;

        // Multiple image and video uploads.
        foreach ($request->file('media_files', []) as $file) {
            $isImage = str_starts_with($file->getMimeType(), 'image/');

            $folder = $isImage
                ? 'news'
                : 'news/videos';

            $path = $file->store($folder, 'public');

            $news->media()->create([
                'type' => $isImage ? 'image' : 'video',
                'file_path' => $path,
                'sort_order' => $sortOrder++,
            ]);
        }

        // Multiple external video URLs.
        foreach ($request->input('media_urls', []) as $url) {
            if (blank($url)) {
                continue;
            }

            $news->media()->create([
                'type' => 'video',
                'video_url' => $url,
                'sort_order' => $sortOrder++,
            ]);
        }

        // Backward compatibility: existing single image input.
        if ($request->hasFile('image')) {
            $path = $request->file('image')
                ->store('news', 'public');

            $news->media()->create([
                'type' => 'image',
                'file_path' => $path,
                'sort_order' => $sortOrder++,
            ]);
        }

        // Backward compatibility: existing single video upload.
        if ($request->hasFile('video')) {
            $path = $request->file('video')
                ->store('news/videos', 'public');

            $news->media()->create([
                'type' => 'video',
                'file_path' => $path,
                'sort_order' => $sortOrder++,
            ]);
        }

        // Backward compatibility: existing single video URL.
        if ($request->filled('video_url')) {
            $news->media()->create([
                'type' => 'video',
                'video_url' => $request->input('video_url'),
                'sort_order' => $sortOrder++,
            ]);
        }
    }

    private function syncLegacyMediaFields(News $news): void
    {
        $media = $news->media()->get();

        $news->featured_image = $media
            ->first(fn ($item) => $item->type === 'image' && $item->file_path)
            ?->file_path;

        $news->video_path = $media
            ->first(fn ($item) => $item->type === 'video' && $item->file_path)
            ?->file_path;

        $news->video_url = $media
            ->first(fn ($item) => $item->type === 'video' && $item->video_url)
            ?->video_url;

        $news->save();
    }
}