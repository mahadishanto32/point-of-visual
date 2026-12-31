<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'title', 'slug', 'icon', 'short_description',
        'description', 'features', 'sort_order', 'status',
    ];

    protected $casts = [
        'features' => 'array',
        'status' => 'boolean',
    ];
}
