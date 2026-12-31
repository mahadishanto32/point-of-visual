<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FileManager;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FileManagerController extends Controller
{
    public function index(Request $request): View
    {
        $files = FileManager::query()
            ->when($request->filled('type'), fn ($query) => $query->where('file_type', $request->string('type')))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.file-manager.index', compact('files'));
    }

    public function create(): View
    {
        return view('admin.file-manager.create');
    }

    public function store(Request $request, MediaUploadService $media): RedirectResponse
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'max:20480'],
            'name' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ]);

        $media->upload($request->file('file'), $data['name'] ?? null);

        return redirect()->route('admin.file-managers.index')->with('success', 'File uploaded successfully.');
    }

    public function edit(FileManager $fileManager): View
    {
        return view('admin.file-manager.edit', compact('fileManager'));
    }

    public function update(Request $request, FileManager $fileManager): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ]);

        $fileManager->update($data);

        return redirect()->route('admin.file-managers.index')->with('success', 'File details updated successfully.');
    }

    public function destroy(FileManager $fileManager): RedirectResponse
    {
        Storage::disk('public')->delete($fileManager->file_path);
        $fileManager->delete();

        return back()->with('success', 'File deleted successfully.');
    }
}
