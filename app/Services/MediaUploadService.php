<?php

namespace App\Services;

use App\Models\FileManager;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaUploadService
{
    /**
     * Store an uploaded file and register it in the central file manager.
     */
    public function upload(UploadedFile $file, ?string $name = null): string
    {
        $directory = 'uploads/'.now()->format('Y/m');
        $storedName = $file->hashName();
        $path = Storage::disk('public')->putFileAs($directory, $file, $storedName);

        FileManager::create([
            'name' => $name ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $this->fileType($file->getMimeType()),
            'mime_type' => $file->getMimeType(),
            'extension' => $file->getClientOriginalExtension(),
            'file_size' => $file->getSize() ?: 0,
            'alt_text' => $name,
        ]);

        return $path;
    }

    private function fileType(?string $mimeType): string
    {
        return match (true) {
            str_starts_with((string) $mimeType, 'image/') => 'image',
            str_starts_with((string) $mimeType, 'video/') => 'video',
            default => 'document',
        };
    }
}
