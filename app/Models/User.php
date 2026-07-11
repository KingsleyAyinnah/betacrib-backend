<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'password',
        'role',
        'avatar',
        'transaction_pin',
        'status',
        'email_verified_at',
        'phone_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'phone_verified_at' => 'datetime',
    ];

    // Check Roles
    public function isTenant(): bool
    {
        return $this->role === 'tenant';
    }

    public function isAgent(): bool
    {
        return $this->role === 'agent';
    }

    public function isLandlord(): bool
    {
        return $this->role === 'landlord';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Relationships
    public function kycProfile()
    {
        return $this->hasOne(KycProfile::class);
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function propertiesAsLandlord()
    {
        return $this->hasMany(Property::class, 'landlord_id');
    }

    public function propertiesAsAgent()
    {
        return $this->hasMany(Property::class, 'agent_id');
    }

    public function leasesAsTenant()
    {
        return $this->hasMany(Lease::class, 'tenant_id');
    }

    public function leasesAsLandlord()
    {
        return $this->hasMany(Lease::class, 'landlord_id');
    }

    public function leasesAsAgent()
    {
        return $this->hasMany(Lease::class, 'agent_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function disputes()
    {
        return $this->hasMany(Dispute::class);
    }

    public function locationLogs()
    {
        return $this->hasMany(LocationLog::class);
    }

    public function tenantScore()
    {
        return $this->hasOne(TenantScore::class, 'tenant_id');
    }
}
