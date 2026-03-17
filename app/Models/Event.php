<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{

use HasFactory;

     protected $fillable = [
        'title',
        'short_description',
        'image_path',
        'event_images',
        'long_description',
        'event_date',
        'tag',
        'timing',
        'location',
        'url',
    ];

    protected $casts = [
        'event_images' => 'array',
        'event_date'   => 'date',
    ];
}
