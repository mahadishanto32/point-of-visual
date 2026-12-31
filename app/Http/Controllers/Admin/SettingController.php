<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        return view('admin.setting.index', ['setting' => Setting::firstOrNew()]);
    }

    public function update(Request $request, MediaUploadService $media): RedirectResponse
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'max:4096'],
            'favicon' => ['nullable', 'image', 'max:2048'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'whatsapp' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'working_hours' => ['nullable', 'string', 'max:255'],
            'copyright_text' => ['nullable', 'string', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'og_image' => ['nullable', 'image', 'max:4096'],
        ]);

        $setting = Setting::firstOrNew();

        foreach (['logo', 'favicon', 'og_image'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $media->upload($request->file($field), $setting->site_name);
            } else {
                unset($data[$field]);
            }
        }

        $setting->fill($data)->save();

        return back()->with('success', 'Settings updated successfully.');
    }
}
