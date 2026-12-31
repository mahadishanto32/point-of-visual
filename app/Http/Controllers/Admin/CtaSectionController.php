<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CtaSection;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CtaSectionController extends Controller
{
    public function index(): View
    {
        return view('admin.cta-section.index', ['ctaSection' => CtaSection::firstOrNew()]);
    }

    public function update(Request $request, MediaUploadService $media): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'primary_button_text' => ['nullable', 'string', 'max:255'],
            'primary_button_url' => ['nullable', 'string', 'max:255'],
            'secondary_button_text' => ['nullable', 'string', 'max:255'],
            'secondary_button_url' => ['nullable', 'string', 'max:255'],
            'background_image' => ['nullable', 'image', 'max:4096'],
            'status' => ['nullable', 'boolean'],
        ]);

        $ctaSection = CtaSection::firstOrNew();

        if ($request->hasFile('background_image')) {
            $data['background_image'] = $media->upload($request->file('background_image'), $data['title']);
        } else {
            unset($data['background_image']);
        }

        $data['status'] = $request->boolean('status');
        $ctaSection->fill($data)->save();

        return back()->with('success', 'CTA section updated successfully.');
    }
}
