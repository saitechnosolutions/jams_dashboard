<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseLaboratories extends Model
{
    protected $fillable = ['course_id', 'name', 'description', 'sort_order'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}