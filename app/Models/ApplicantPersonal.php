<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicantPersonal extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'full_name',
        'date_of_birth',
        'age_years',
        'age_months',
        'age_days',
        'gender',
        'blood_group',
        'mother_tongue',
        'place_of_birth',
        'religion',
        'community',
        'caste',
        'father_guardian_name',
        'father_occupation',
        'mother_name',
        'mother_occupation',
        'is_indian_citizen',
        'family_income_per_annum',
        'permanent_address',
        'pin_code',
        'phone',
        'father_mobile',
        'mother_mobile',
        'home_mobile',
        'candidate_mobile',
        'candidate_email',
    ];

    protected $casts = [
        'date_of_birth'   => 'date',
        'is_indian_citizen' => 'boolean',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function getFormattedDobAttribute(): string
    {
        return $this->date_of_birth?->format('d M Y') ?? '—';
    }

    public function getAgeStringAttribute(): string
    {
        if (!$this->age_years) return '—';
        return "{$this->age_years} Y {$this->age_months} M {$this->age_days} D";
    }
}
