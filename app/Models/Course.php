<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'ebrochure_path',
        'duration',
        'is_active',
        'sort_order',
        'course_category_id',
        'per_batch_count',
        'image_path',
        'non_sponsored_fees',
        'sponsored_fees'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // ── Auto-generate slug ──────────────────────────────────────────────────
    protected static function booted(): void
    {
        static::creating(function (Course $course) {
            if (empty($course->slug)) {
                $course->slug = Str::slug($course->name);
            }
        });
    }

    // ── Relationships ───────────────────────────────────────────────────────
    public function batches()
    {
        return $this->hasMany(CourseBatch::class)->orderBy('sort_order');
    }

    public function eligibilities()
    {
        return $this->hasMany(CourseEligibility::class)->orderBy('sort_order');
    }

    public function fees()
    {
        return $this->hasMany(CourseFees::class)->orderBy('sort_order');
    }

    public function studyAreas()
    {
        return $this->hasMany(CourseStudyArea::class)->orderBy('sort_order');
    }

    public function laboratories()
    {
        return $this->hasMany(CourseLaboratories::class)->orderBy('sort_order');
    }

    public function rulesAndRegulations()
    {
        return $this->hasMany(RulesAndRegulations::class);
    }

    public function documents()
    {
        return $this->hasMany(CourseDocument::class)->orderBy('sort_order');
    }

    public function courseCategory()
    {
        return $this->belongsTo(CourseCategory::class, 'course_id', 'id');
    }

    // ── Helpers ─────────────────────────────────────────────────────────────
    public function getEbrochureUrlAttribute(): ?string
    {
        return $this->ebrochure_path
            ? asset('storage/' . $this->ebrochure_path)
            : null;
    }
}
