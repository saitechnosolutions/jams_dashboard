<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Placement extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'placements';

    protected $fillable = [
        'category',
        'name',
        'photo',
        'batch_year',
        'course_name',
        'is_active',
        'sort_order',
        'rank'
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    // ── Category constants ───────────────────────────────────
    const CATEGORY_ALL_INDIA = 'all_india_rank';
    const CATEGORY_RANK      = 'rank_holder';

    public static function categories(): array
    {
        return [
            self::CATEGORY_ALL_INDIA => 'All India Rank Holder',
            self::CATEGORY_RANK      => 'Rank Holder',
        ];
    }

    // ── Scopes ───────────────────────────────────────────────
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAllIndiaRank($query)
    {
        return $query->where('category', self::CATEGORY_ALL_INDIA);
    }

    public function scopeRankHolder($query)
    {
        return $query->where('category', self::CATEGORY_RANK);
    }

    // ── Accessors ────────────────────────────────────────────
    public function getCategoryLabelAttribute(): string
    {
        return self::categories()[$this->category] ?? ucfirst($this->category);
    }
}
