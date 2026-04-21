<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Agent extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'agent_id',
        'name',
        'email',
        'mobile_number',
        'address',
        'password',
        'status',
    ];

    protected $hidden = ['password'];

    protected $casts = ['password' => 'hashed'];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($agent) {
            $agent->agent_id = self::generateAgentId();
        });
    }

    public static function generateAgentId(): string
    {
        $latest = self::withTrashed()->latest('id')->first();
        $nextNumber = $latest ? ($latest->id + 1) : 1;
        return 'AGT-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('mobile_number', 'like', "%{$search}%")
              ->orWhere('agent_id', 'like', "%{$search}%");
        });
    }
}
