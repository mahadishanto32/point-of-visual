<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name', 'tagline', 'logo', 'favicon',
        'phone', 'email', 'whatsapp', 'address',
        'working_hours', 'copyright_text',
        'meta_title', 'meta_description', 'og_image',
    ];
}
