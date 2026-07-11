<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'landlord_id',
        'agent_id',
        'title',
        'description',
        'address',
        'city',
        'state',
        'geo_lat',
        'geo_lng',
        'rent_amount',
        'caution_deposit',
        'agent_fee_percent',
        'property_type',
        'status',
        'verified_score',
    ];

    protected $casts = [
        'geo_lat' => 'double',
        'geo_lng' => 'double',
        'rent_amount' => 'decimal:2',
        'caution_deposit' => 'decimal:2',
        'agent_fee_percent' => 'decimal:2',
        'verified_score' => 'integer',
    ];

    public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function media()
    {
        return $this->hasMany(PropertyMedia::class);
    }

    public function reviews()
    {
        return $this->hasMany(PropertyReview::class);
    }

    public function leases()
    {
        return $this->hasMany(Lease::class);
    }
}
