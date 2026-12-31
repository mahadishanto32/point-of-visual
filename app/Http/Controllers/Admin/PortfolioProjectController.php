<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioCategory;
use App\Models\PortfolioProject;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PortfolioProjectController extends Controller
{
    public function index(): View
    {
        return view('admin.portfolio-project.index', [
            'projects' => PortfolioProject::with('category')->orderBy('sort_order')->orderBy('id')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.portfolio-project.create', ['categories' => $this->categories()]);
    }

    public function store(Request $request, MediaUploadService $media): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title']);
        $data['thumbnail'] = $request->file('thumbnail') ? $media->upload($request->file('thumbnail'), $data['title']) : null;
        $data['gallery'] = $this->uploadGallery($request, $media, $data['title']);
        $data['featured'] = $request->boolean('featured');
        $data['status'] = $request->boolean('status');
        PortfolioProject::create($data);

        return redirect()->route('admin.portfolio-projects.index')->with('success', 'Portfolio project created successfully.');
    }

    public function edit(PortfolioProject $portfolioProject): View
    {
        return view('admin.portfolio-project.edit', [
            'portfolioProject' => $portfolioProject,
            'categories' => $this->categories(),
        ]);
    }

    public function update(Request $request, PortfolioProject $portfolioProject, MediaUploadService $media): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title'], $portfolioProject->id);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $media->upload($request->file('thumbnail'), $data['title']);
        } else {
            unset($data['thumbnail']);
        }

        $gallery = $this->uploadGallery($request, $media, $data['title']);
        if ($gallery !== []) {
            $data['gallery'] = $gallery;
        } else {
            unset($data['gallery']);
        }

        $data['featured'] = $request->boolean('featured');
        $data['status'] = $request->boolean('status');
        $portfolioProject->update($data);

        return redirect()->route('admin.portfolio-projects.index')->with('success', 'Portfolio project updated successfully.');
    }

    public function destroy(PortfolioProject $portfolioProject): RedirectResponse
    {
        $portfolioProject->delete();

        return back()->with('success', 'Portfolio project deleted successfully.');
    }

    /** @return array<string, mixed> */
    private function validated(Request $request): array
    {
        return $request->validate([
            'portfolio_category_id' => ['nullable', 'exists:portfolio_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'max:4096'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'max:4096'],
            'description' => ['nullable', 'string'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'service_name' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    /** @return array<int, string> */
    private function uploadGallery(Request $request, MediaUploadService $media, string $title): array
    {
        return collect($request->file('gallery', []))
            ->map(fn ($file) => $media->upload($file, $title))
            ->values()
            ->all();
    }

    private function categories()
    {
        return PortfolioCategory::where('status', true)->orderBy('sort_order')->orderBy('name')->get();
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $slug = Str::slug($source);
        $original = $slug;
        $counter = 1;

        while (PortfolioProject::where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = $original.'-'.$counter++;
        }

        return $slug;
    }
}
