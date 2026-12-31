<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSection extends Model
{
    protected $fillable = [
        'title', 'description', 'content', 'image',
        'location', 'highlights', 'status',
    ];

    protected $casts = [
        'highlights' => 'array',
        'status' => 'boolean',
    ];
}
