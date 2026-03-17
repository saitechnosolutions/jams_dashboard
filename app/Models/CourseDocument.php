<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseDocument extends Model
{
    protected $fillable = ['course_id', 'document_name', 'is_mandatory', 'note', 'sort_order'];

    protected $casts = [
        'is_mandatory' => 'boolean',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}