<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Storage;

class ApplicantDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'document_type',
        'document_name',
        'file_path',
        'file_type',
        'file_size',
        'is_original',
        'is_attested',
        'remarks',
    ];

    protected $casts = [
        'is_original'  => 'boolean',
        'is_attested'  => 'boolean',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function getFileSizeHumanAttribute(): string
    {
        $bytes = $this->file_size ?? 0;
        if ($bytes < 1024)       return $bytes . ' B';
        if ($bytes < 1048576)    return round($bytes / 1024, 1) . ' KB';
        return round($bytes / 1048576, 2) . ' MB';
    }

    public function getPublicUrlAttribute(): string
    {
        return Storage::url($this->file_path);
    }

    public function getDocumentLabelAttribute(): string
    {
        return match($this->document_type) {
            '10th_marksheet'               => '10th Mark Sheet',
            '12th_marksheet'               => '12th Mark Sheet',
            'transfer_certificate'          => 'Transfer Certificate',
            'passport'                      => 'Passport',
            'community_certificate'         => 'Community Certificate',
            'birth_certificate'             => 'Birth Certificate',
            'medical_fitness_certificate'   => 'Medical Fitness Certificate',
            'passport_size_photo'           => 'Passport Size Photo',
            'diploma_marksheet'             => 'Diploma Marksheet',
            'degree_marksheet'              => 'Degree Marksheet',
            'provisional_degree_certificate' => 'Provisional/Degree Certificate',
            'stamp_size_photo'              => 'Stamp Size Photo',
            default                         => 'Other Document',
        };
    }
}
