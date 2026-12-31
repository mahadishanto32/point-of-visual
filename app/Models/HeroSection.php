<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    protected $fillable = [
        'title', 'subtitle', 'description',
        'primary_button_text', 'primary_button_url',
        'secondary_button_text', 'secondary_button_url',
        'hero_image', 'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
