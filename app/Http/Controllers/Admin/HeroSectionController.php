<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSection;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSectionController extends Controller
{
    public function index(): View
    {
        return view('admin.hero-section.index', ['heroSection' => HeroSection::firstOrNew()]);
    }

    public function update(Request $request, MediaUploadService $media): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'primary_button_text' => ['nullable', 'string', 'max:255'],
            'primary_button_url' => ['nullable', 'string', 'max:255'],
            'secondary_button_text' => ['nullable', 'string', 'max:255'],
            'secondary_button_url' => ['nullable', 'string', 'max:255'],
            'hero_image' => ['nullable', 'image', 'max:4096'],
            'status' => ['nullable', 'boolean'],
        ]);

        $heroSection = HeroSection::firstOrNew();

        if ($request->hasFile('hero_image')) {
            $data['hero_image'] = $media->upload($request->file('hero_image'), $data['title']);
        } else {
            unset($data['hero_image']);
        }

        $data['status'] = $request->boolean('status');
        $heroSection->fill($data)->save();

        return back()->with('success', 'Hero section updated successfully.');
    }
}
