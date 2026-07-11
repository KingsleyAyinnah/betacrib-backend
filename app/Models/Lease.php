<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lease extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'tenant_id',
        'landlord_id',
        'agent_id',
        'start_date',
        'end_date',
        'rent_amount',
        'caution_deposit',
        'service_charge',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'rent_amount' => 'decimal:2',
        'caution_deposit' => 'decimal:2',
        'service_charge' => 'decimal:2',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function escrow()
    {
        return $this->hasOne(Escrow::class);
    }

    public function inspections()
    {
        return $this->hasMany(Inspection::class);
    }

    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }

    public function disputes()
    {
        return $this->hasMany(Dispute::class);
    }

    public function maintenanceTickets()
    {
        return $this->hasMany(MaintenanceTicket::class);
    }
}
