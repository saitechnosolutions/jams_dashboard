<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicantDeclaration extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'declaration_date',
        'declaration_place',
        'agreed_to_terms',
        'agreed_at',
        'identification_mark_1',
        'identification_mark_2',
        'hair_color',
        'eye_color',
        'height',
    ];

    protected $casts = [
        'declaration_date' => 'date',
        'agreed_to_terms'  => 'boolean',
        'agreed_at'        => 'datetime',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
