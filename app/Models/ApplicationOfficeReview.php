<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationOfficeReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'application_received_on',
        'reference_no',
        'entrance_exam_mark',
        'entrance_exam_rank',
        'academic_standard',
        'verified_10th_english_pct',
        'verified_12th_english_pct',
        'verified_pcm_pct',
        'verified_total_pct',
        'academic_counselor',
        'accounts_clerk',
        'office_incharge',
        'principal_director',
        'chairman',
        'review_remarks',
    ];

    protected $casts = [
        'application_received_on' => 'date',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
