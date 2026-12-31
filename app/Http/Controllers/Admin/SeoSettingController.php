<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoSetting;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeoSettingController extends Controller
{
    public function index(): View
    {
        return view('admin.seo-setting.index', ['seoSetting' => SeoSetting::firstOrNew(['page' => 'home'])]);
    }

    public function update(Request $request, MediaUploadService $media): RedirectResponse
    {
        $data = $request->validate([
            'page' => ['required', 'string', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
            'og_image' => ['nullable', 'image', 'max:4096'],
        ]);

        $seoSetting = SeoSetting::firstOrNew(['page' => $data['page']]);

        if ($request->hasFile('og_image')) {
            $data['og_image'] = $media->upload($request->file('og_image'), $data['meta_title'] ?? $data['page']);
        } else {
            unset($data['og_image']);
        }

        $seoSetting->fill($data)->save();

        return back()->with('success', 'SEO settings updated successfully.');
    }
}
