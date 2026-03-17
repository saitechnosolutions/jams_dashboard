<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseEligibility extends Model
{
    protected $fillable = ['course_id', 'category', 'description', 'sort_order'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}