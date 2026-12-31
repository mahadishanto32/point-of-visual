<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutSectionController extends Controller
{
    public function index(): View
    {
        return view('admin.about-section.index', ['aboutSection' => AboutSection::firstOrNew()]);
    }

    public function update(Request $request, MediaUploadService $media): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
            'location' => ['nullable', 'string', 'max:255'],
            'highlights' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
        ]);

        $aboutSection = AboutSection::firstOrNew();

        if ($request->hasFile('image')) {
            $data['image'] = $media->upload($request->file('image'), $data['title']);
        } else {
            unset($data['image']);
        }

        $data['highlights'] = $this->lines($data['highlights'] ?? null);
        $data['status'] = $request->boolean('status');
        $aboutSection->fill($data)->save();

        return back()->with('success', 'About section updated successfully.');
    }

    /** @return array<int, string> */
    private function lines(?string $value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $value))));
    }
}
