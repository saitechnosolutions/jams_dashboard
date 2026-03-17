<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseStudyArea extends Model
{
    protected $fillable = ['course_id', 'title', 'description', 'sort_order'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}