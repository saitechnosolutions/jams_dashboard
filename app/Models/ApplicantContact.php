<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicantContact extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'full_name',
        'address',
        'pincode',
        'phone',
        'mobile',
        'email',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
