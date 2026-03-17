<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseBatch extends Model
{
    protected $fillable = ['course_id', 'label', 'value', 'sort_order'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}