<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutSectionController extends Controller
{
    public function update(Request $request)
    {
        // 1. Validate input
        $validated = $request->validate([
            'about_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],

            'badge_text' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],

            'vision_title' => ['nullable', 'string', 'max:255'],
            'vision_content' => ['nullable', 'string', 'max:10000'],

            'mission_title' => ['nullable', 'string', 'max:255'],
            'mission_content' => ['nullable', 'string', 'max:10000'],
        ]);

        // 2. Get the existing About Section record
        // If it does not exist, create a new one
        $aboutSection = AboutSection::first() ?? new AboutSection();

        // 3. Handle image upload
        if ($request->hasFile('about_image')) {

            $oldImage = $aboutSection->image_path;

            $aboutSection->image_path = $request->file('about_image')
                ->store('about', 'public');

            // Delete old image after uploading the new one
            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        }

        // 4. Save text fields
        $aboutSection->fill([
            'badge_text' => $validated['badge_text'] ?? null,
            'title' => $validated['title'] ?? null,
            'description' => $validated['description'] ?? null,
            'vision_title' => $validated['vision_title'] ?? null,
            'vision_content' => $validated['vision_content'] ?? null,
            'mission_title' => $validated['mission_title'] ?? null,
            'mission_content' => $validated['mission_content'] ?? null,
        ]);

        // 5. Save everything to database
        $aboutSection->save();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'About section updated successfully.');
    }
}