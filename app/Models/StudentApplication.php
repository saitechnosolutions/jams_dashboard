<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        // Program
        'course_id', 'batch_id', 'admission_fees', 'duration',
        // Personal
        'first_name', 'last_name', 'date_of_birth', 'gender',
        'region', 'place_of_birth', 'community', 'caste',
        // Contact
        'whatsapp_number', 'phone_number', 'email',
        // Identity
        'is_indian_citizen', 'aadhar_number', 'passport_number',
        'has_indos_number', 'indos_number',
        // Family
        'father_first_name', 'father_mobile', 'mother_name',
        'mother_mobile', 'annual_income',
        // Address
        'present_address', 'referred_through',
        // 10th
        'tenth_school_name', 'tenth_board', 'tenth_year_of_passing',
        'tenth_total_mark', 'tenth_obtained_mark', 'tenth_percentage',
        'tenth_english_total', 'tenth_english_obtained', 'tenth_english_percentage',
        // 12th
        'has_passed_12th', 'twelfth_school_name', 'twelfth_board',
        'twelfth_year_of_passing', 'twelfth_total_mark', 'twelfth_physics',
        'twelfth_chemistry', 'twelfth_maths', 'twelfth_percentage',
        'twelfth_english_total', 'twelfth_english_obtained', 'twelfth_english_percentage',
        // Diploma
        'diploma_qualification', 'diploma_institution', 'diploma_board',
        'diploma_year_of_passing', 'diploma_english_obtained', 'diploma_percentage',
        // College
        'college_qualification', 'college_institution', 'college_board',
        'college_year_of_passing', 'college_course_name',
        // Documents
        'doc_passport_photo', 'doc_tenth_marksheet', 'doc_twelfth_marksheet',
        'doc_degree_certificate', 'doc_tc_migration', 'doc_community_certificate',
        'doc_birth_certificate', 'doc_medical_fitness',
        // Declarations
        'student_declaration', 'parent_declaration',
        // Status
        'status', 'application_number',
        'student_id'
    ];

    protected $casts = [
        'date_of_birth'     => 'date',
        'is_indian_citizen' => 'boolean',
        'has_indos_number'  => 'boolean',
        'has_passed_12th'   => 'boolean',
        'student_declaration' => 'boolean',
        'parent_declaration'  => 'boolean',
    ];

    // Auto-generate application number on create
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {

            $model->application_number = 'APP-' . strtoupper(uniqid());
        });
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'submitted'    => 'primary',
            'under_review' => 'warning',
            'approved'     => 'success',
            'rejected'     => 'danger',
            default        => 'secondary',
        };
    }

    // Relationships (assumes Course & Batch models exist)
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function paymentHistory()
    {
        return $this->hasMany(StudentPaymentHistory::class, 'student_application_id', 'id');
    }

    // public function batch()
    // {
    //     return $this->belongsTo(Batch::class);
    // }
}