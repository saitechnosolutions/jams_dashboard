<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
     use HasFactory;

    protected $fillable = [
        'announcement_text',
        'date',
        'time',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public const STATUSES = ['Active', 'Inactive'];

    /**
     * Formatted time for display (e.g. 02:30 PM)
     */
    public function getFormattedTimeAttribute(): string
    {
        return \Carbon\Carbon::createFromFormat('H:i:s', $this->time)->format('h:i A');
    }
}
