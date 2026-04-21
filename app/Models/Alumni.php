<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
     protected $table = 'alumni';
 
    protected $fillable = [
        'name',
        'course',
        'text',
        'image',
        'is_active',
        'sort_order',
    ];
 
    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];
 
    /**
     * Public URL for the alumni photo.
     */
    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('images/default-avatar.png');
    }
 
    /**
     * Initials for avatar fallback.
     */
    public function getInitialsAttribute(): string
    {
        $parts = explode(' ', trim($this->name));
        $init  = strtoupper(substr($parts[0], 0, 1));
        if (isset($parts[1])) {
            $init .= strtoupper(substr($parts[1], 0, 1));
        }
        return $init;
    }
}