<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicantMark extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'qualification_level',
        'english_percentage',
        'total_percentage',
        'ems_percentage',
        'pcm_percentage',
    ];

    protected $casts = [
        'english_percentage' => 'decimal:2',
        'total_percentage'   => 'decimal:2',
        'ems_percentage'     => 'decimal:2',
        'pcm_percentage'     => 'decimal:2',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function getLevelLabelAttribute(): string
    {
        return match($this->qualification_level) {
            '10th'     => '10th Standard',
            '12th'     => '12th Standard',
            'iti_ncvt' => 'ITI / NCVT',
            'degree'   => 'Degree',
            default    => $this->qualification_level,
        };
    }
}
