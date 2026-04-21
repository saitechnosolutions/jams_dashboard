<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

   protected $fillable = [
        'name',
        'email',
        'mobile_number',
        'date_of_birth',
        'password',
        'is_verified',
        'otp_verfication_status',
        'otp',
        'otp_expires_at',
        'user_type',
        'refered_agent_id'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_of_birth'     => 'date',
        'password'          => 'hashed',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

     // ── Accessor: get primary role name ───────────────────────────────────────
    public function getPrimaryRoleAttribute(): string
    {
        return $this->roles->first()?->name ?? 'No Role';
    }

    // ── Accessor: formatted date of birth ─────────────────────────────────────
    public function getFormattedDobAttribute(): string
    {
        return $this->date_of_birth
            ? $this->date_of_birth->format('d M Y')
            : '—';
    }

    public function studentApplications()
    {
        return $this->hasMany(StudentApplication::class, 'student_id', 'id');
    }
}
