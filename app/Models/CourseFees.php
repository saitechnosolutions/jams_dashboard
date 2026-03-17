<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseFees extends Model
{
    protected $fillable = [
        'course_id', 'fee_label',
        'year_1_amount', 'year_2_amount', 'year_3_amount',
        'fee_note', 'sort_order',
    ];

    protected $casts = [
        'year_1_amount' => 'decimal:2',
        'year_2_amount' => 'decimal:2',
        'year_3_amount' => 'decimal:2',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}