<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inspection extends Model
{
    use HasFactory;

    protected $fillable = [
        'lease_id',
        'property_id',
        'tenant_id',
        'agent_id',
        'scheduled_at',
        'checkin_lat',
        'checkin_lng',
        'status',
        'proof_media_path',
        'pin_verified_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'checkin_lat' => 'double',
        'checkin_lng' => 'double',
        'pin_verified_at' => 'datetime',
    ];

    public function lease()
    {
        return $this->belongsTo(Lease::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}
