<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Application extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference_no',
        'form_no',
        'status',
        'course_bsc_nautical',
        'course_gp_rating',
        'course_other',
        'course_other_name',
        'referral_source',
        'admitted_under',
        'admitted_course',
        'office_remarks',
        'passport_photo',
    ];

    protected $casts = [
        'course_bsc_nautical' => 'boolean',
        'course_gp_rating'    => 'boolean',
        'course_other'        => 'boolean',
    ];

    // ── Relationships ──────────────────────────────────────────────────────

    public function contact()
    {
        return $this->hasOne(ApplicantContact::class);
    }

    public function personal()
    {
        return $this->hasOne(ApplicantPersonal::class);
    }

    public function education()
    {
        return $this->hasOne(ApplicantEducation::class);
    }

    public function marks()
    {
        return $this->hasMany(ApplicantMark::class);
    }

    public function declaration()
    {
        return $this->hasOne(ApplicantDeclaration::class);
    }

    public function documents()
    {
        return $this->hasMany(ApplicantDocument::class);
    }

    public function medical()
    {
        return $this->hasOne(ApplicantMedical::class);
    }

    public function officeReview()
    {
        return $this->hasOne(ApplicationOfficeReview::class);
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    public function getCoursesListAttribute(): string
    {
        $courses = [];
        if ($this->course_bsc_nautical) $courses[] = 'B.Sc. Nautical Science';
        if ($this->course_gp_rating)    $courses[] = 'GP Rating';
        if ($this->course_other)        $courses[] = $this->course_other_name ?? 'Other';
        return implode(', ', $courses);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'draft'        => '🟡 Draft',
            'submitted'    => '🔵 Submitted',
            'under_review' => '🟠 Under Review',
            'approved'     => '🟢 Approved',
            'rejected'     => '🔴 Rejected',
            default        => $this->status,
        };
    }
}