<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudioFeature extends Model
{
    protected $fillable = [
        'title', 'description', 'icon', 'points',
        'image', 'sort_order', 'status',
    ];

    protected $casts = [
        'points' => 'array',
        'status' => 'boolean',
    ];
}
