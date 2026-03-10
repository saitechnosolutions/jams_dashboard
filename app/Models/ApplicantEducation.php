<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicantEducation extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'education_qualification',
        'school_college_name',
        'board_university_name',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
