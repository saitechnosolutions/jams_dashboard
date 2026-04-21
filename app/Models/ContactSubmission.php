<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContactSubmission extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'first_name', 'last_name', 'email',
        'mobile_number', 'course_id', 'message',
        'status', 'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function scopeNewSubmissions($query)   { return $query->where('status', 'New'); }
    public function scopeRead($query)              { return $query->where('status', 'Read'); }
    public function scopeReplied($query)           { return $query->where('status', 'Replied'); }
}