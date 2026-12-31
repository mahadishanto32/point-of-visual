<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CtaSection extends Model
{
    protected $fillable = [
        'title', 'description',
        'primary_button_text', 'primary_button_url',
        'secondary_button_text', 'secondary_button_url',
        'background_image', 'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
