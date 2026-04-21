<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizationStaff extends Model
{
    use HasFactory;

    protected $table = 'organization_staff';

    protected $fillable = [
        'category',
        'image',
        'experience',
        'description',
        'role_name',
        'email',
    ];

    public const CATEGORIES = [
        'Governing Council'   => 'Governing Council',
        'Admission'        => 'Admission',
        'Faculty'          => 'Faculty',
        'Instructions'     => 'Instructions',
        'Visiting Faculty' => 'Visiting Faculty',
    ];

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('images/default-avatar.png');
    }
}
