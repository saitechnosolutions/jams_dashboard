<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicantMedical extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'medical_test_required',
        'medical_form_no',
        'eye_sight',
        'eye_sight_details',
        'color_blindness',
        'medically_fit',
    ];

    protected $casts = [
        'medical_test_required' => 'boolean',
        'color_blindness'       => 'boolean',
        'medically_fit'         => 'boolean',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}