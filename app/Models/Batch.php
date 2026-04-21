<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Batch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'batch_name',
        // 'batch_id',
        'course_id',
        'batch_start_date',
        'application_start_date',
        'batch_end_date',
        'application_end_date',
        'status',
        'batch_type',
        'per_batch_count'
    ];

    protected $casts = [
        'batch_start_date' => 'date',
        'batch_end_date'   => 'date',
        'application_start_date'   => 'date',
        'application_end_date'   => 'date',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    /**
     * The course this batch belongs to.
     */
    public function course(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'Inactive');
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    /**
     * Human-readable duration string.
     */
    public function getDurationAttribute(): string
    {
        return $this->start_date->format('d M Y') . ' – ' . $this->end_date->format('d M Y');
    }
}
