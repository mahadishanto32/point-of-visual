<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioProject extends Model
{
    protected $fillable = [
        'portfolio_category_id', 'title', 'slug',
        'thumbnail', 'gallery', 'description',
        'project_url', 'service_name',
        'sort_order', 'featured', 'status',
    ];

    protected $casts = [
        'gallery' => 'array',
        'featured' => 'boolean',
        'status' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(PortfolioCategory::class);
    }
}
