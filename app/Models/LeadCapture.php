<?php

// app/Models/LeadCapture.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadCapture extends Model
{
    /**
     * Valid course options — kept here so the controller, validation,
     * and any future front-end can reference a single source of truth.
     */
    public const COURSES = [
        'B.SC NAUTICAL SCIENCE',
        'DNS',
        'ETO',
        'GP RATING',
        'CATERING (OCCP)',
        'STCW',
        'STSDSD',
        'Ref.PST',
        'Ref.FPFF',
        'OCTCO',
        'Not yet decided',
    ];

    protected $fillable = [
        'name',
        'mobile_number',
        'email',
        'location',
        'course',
    ];

    /**
     * Cast created_at / updated_at to Carbon automatically.
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
