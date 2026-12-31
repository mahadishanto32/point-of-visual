<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudioFeature;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudioFeatureController extends Controller
{
    public function index(): View
    {
        return view('admin.studio-feature.index', ['studioFeatures' => StudioFeature::orderBy('sort_order')->orderBy('id')->paginate(10)]);
    }

    public function create(): View
    {
        return view('admin.studio-feature.create');
    }

    public function store(Request $request, MediaUploadService $media): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image'] = $request->file('image') ? $media->upload($request->file('image'), $data['title']) : null;
        $data['points'] = $this->lines($data['points'] ?? null);
        $data['status'] = $request->boolean('status');
        StudioFeature::create($data);

        return redirect()->route('admin.studio-features.index')->with('success', 'Studio feature created successfully.');
    }

    public function edit(StudioFeature $studioFeature): View
    {
        return view('admin.studio-feature.edit', compact('studioFeature'));
    }

    public function update(Request $request, StudioFeature $studioFeature, MediaUploadService $media): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $media->upload($request->file('image'), $data['title']);
        } else {
            unset($data['image']);
        }

        $data['points'] = $this->lines($data['points'] ?? null);
        $data['status'] = $request->boolean('status');
        $studioFeature->update($data);

        return redirect()->route('admin.studio-features.index')->with('success', 'Studio feature updated successfully.');
    }

    public function destroy(StudioFeature $studioFeature): RedirectResponse
    {
        $studioFeature->delete();

        return back()->with('success', 'Studio feature deleted successfully.');
    }

    /** @return array<string, mixed> */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:255'],
            'points' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    /** @return array<int, string> */
    private function lines(?string $value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $value))));
    }
}
