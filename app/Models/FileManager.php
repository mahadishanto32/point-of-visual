<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileManager extends Model
{
    protected $fillable = [
        'name', 'file_name', 'file_path', 'file_type',
        'mime_type', 'extension', 'file_size', 'alt_text',
    ];
}
