<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class StudentApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        // Program
        'course_id', 'batch_id', 'duration', 'course_code',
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
        'student_id','temp_application_no',

         'surname', 'given_name',
        'next_of_kin_name', 'next_of_kin_contact',

        // Document details
        'passport_expiry', 'cdc_number', 'cdc_expiry', 'bsid_number',

        // Uploads (existing: doc_passport_photo, doc_medical_fitness)
        'doc_cdc', 'doc_efa', 'doc_pst', 'doc_fpff',
        'doc_bsid', 'doc_photo', 'doc_sign',

        // Step tracker
        'current_step','department_name',

        'medical_standard_med', 'imect_rank', 'doc_passport', 'doc_signature', 'doc_imect_rank_card',
        'doc_degree_overall_marksheet_and_certificate','doc_iti_overall_marksheet_and_certificate', 'terms_and_confitions',
        'privacy_policy', 'return_policy', 'degree_college_qualification', 'degree_college_institution', 'degree_department_name', 'degree_college_board', 'degree_college_year_of_passing',
        'degree_percentage','iti_percentage', 'rules_and_regulations'
    ];

    protected $casts = [
        'date_of_birth'     => 'date',
        'passport_expiry'    => 'date',
        'cdc_expiry'         => 'date',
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

        if(isset(Auth::user()->refered_agent_id))
            {
                $model->agent_id = Auth::user()->refered_agent_id;
            }

         $lastApplication = StudentApplication::orderBy('id', 'desc')->first();

        if ($lastApplication && $lastApplication->temp_application_no) {
            // Extract number from APP-1000001
            $lastNumber = (int) str_replace('APP-', '', $lastApplication->temp_application_no);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1000000;
        }

        $applicationNumber = 'APP-' . $nextNumber;

            $model->temp_application_no = $applicationNumber;
        });

//         static::creating(function ($model) {

//     // Course code must be passed while creating
//     $course = Course::find($model->course_id);
//     $courseCode = $course->course_code; // ex: JNS26

//     if (!$courseCode) {
//         throw new \Exception("Course code is required");
//     }

//     // Get last record for same course
//     $lastApplication = StudentApplication::where('course_code', $courseCode)
//         ->orderBy('id', 'desc')
//         ->first();

//     if ($lastApplication && $lastApplication->application_number) {

//         // Extract last number (after -)
//         $parts = explode('-', $lastApplication->application_number);

//         $lastNumber = isset($parts[1]) ? (int)$parts[1] : 0;

//         $nextNumber = $lastNumber + 1;

//     } else {

//         $nextNumber = 100; // default start
//     }

//     // Generate final application number
//     $model->application_number = $courseCode .date("Y"). '-' . $nextNumber;
// });
    }

     public function getFullNameAttribute(): string
    {
        if ($this->given_name || $this->surname) {
            return trim(($this->given_name ?? '') . ' ' . ($this->surname ?? ''));
        }
        return trim(($this->first_name ?? '') . ' ' . ($this->last_name ?? ''));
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

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    public const STEP_PERSONAL  = 1;
    public const STEP_DOCUMENTS = 2;
    public const STEP_UPLOADS   = 3;
    public const DECLARATION   = 4;
    public const TOTAL_STEPS    = 4;

    public function isStepComplete(int $step): bool
    {
        return ($this->current_step ?? 1) > $step;
    }


    public static function seafarerDocFields(): array
    {
        return [
            'doc_passport_photo' => [
                'label'    => 'Passport',
                'required' => true,
                'note'     => '',
                'accept'   => '.pdf,.jpg,.jpeg,.png',
            ],
            'doc_cdc' => [
                'label'    => 'CDC',
                'required' => false,
                'note'     => 'Mandatory for EFA, PSSR, OCTCO, Ref.PST, Ref.FPFF',
                'accept'   => '.pdf,.jpg,.jpeg,.png',
            ],
            'doc_efa' => [
                'label'    => 'EFA',
                'required' => false,
                'note'     => 'Mandatory for OCTCO, Ref.PST, Ref.FPFF',
                'accept'   => '.pdf,.jpg,.jpeg,.png',
            ],
            'doc_pst' => [
                'label'    => 'PST',
                'required' => false,
                'note'     => 'Mandatory for Ref.PST',
                'accept'   => '.pdf,.jpg,.jpeg,.png',
            ],
            'doc_fpff' => [
                'label'    => 'FPFF',
                'required' => false,
                'note'     => 'Mandatory for OCTCO, Ref.FPFF',
                'accept'   => '.pdf,.jpg,.jpeg,.png',
            ],
            'doc_bsid' => [
                'label'    => 'BSID',
                'required' => false,
                'note'     => 'Mandatory for EFA, PSSR, OCTCO, Ref.PST, Ref.FPFF',
                'accept'   => '.pdf,.jpg,.jpeg,.png',
            ],
            'doc_medical_fitness' => [
                'label'    => 'Valid DG Approved Medical Fitness Certificate',
                'required' => true,
                'note'     => '',
                'accept'   => '.pdf,.jpg,.jpeg,.png',
            ],
            'doc_photo' => [
                'label'    => 'Photo',
                'required' => true,
                'note'     => 'Passport-size photograph',
                'accept'   => '.jpg,.jpeg,.png',
            ],
            'doc_sign' => [
                'label'    => 'Signature',
                'required' => true,
                'note'     => 'Clear signature on white background',
                'accept'   => '.jpg,.jpeg,.png',
            ],
        ];
    }
}