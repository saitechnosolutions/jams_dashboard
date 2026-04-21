<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Testimonials extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'testimonials';

    protected $fillable = [
        'name',
        'batch',
        'department',
        'content',
        'star_rating',
        'photo',
        'is_active',
    ];

    protected $casts = [
        'star_rating' => 'integer',
        'is_active'   => 'boolean',
    ];

    // ── Scopes ──────────────────────────────────────────────

    /** Only active testimonials (for frontend display) */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** Order by star rating descending */
    public function scopeTopRated($query)
    {
        return $query->orderByDesc('star_rating');
    }

    // ── Accessors ────────────────────────────────────────────

    /** Returns filled + empty star arrays for use in blade */
    public function getStarsAttribute(): array
    {
        return [
            'filled' => $this->star_rating,
            'empty'  => 5 - $this->star_rating,
        ];
    }
}