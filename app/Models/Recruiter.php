<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;


class Recruiter extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'recruiters';

    protected $fillable = [
        'company_name',
        'company_logo',
        'description',
        'testimonial_content',
        'is_active',
        'sort_order',
        'category'
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    // ── Scopes ───────────────────────────────────────────────
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('company_name');
    }

    // ── Accessors ────────────────────────────────────────────

    /** First letter of company name for avatar placeholder */
    public function getInitialsAttribute(): string
    {
        $words = explode(' ', trim($this->company_name));
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($this->company_name, 0, 2));
    }

    /** Truncated description for cards */
    public function getShortDescriptionAttribute(): string
    {
        return Str::limit($this->description ?? '', 100);
    }
}
