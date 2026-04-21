<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
     protected $fillable = [
        'title',
        'category',
        'short_description',
        'image_path',
        'is_active',
         'extra_photos',
        'sort_order',
    ];

    protected $casts = [
        'extra_photos' => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
