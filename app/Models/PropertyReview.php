<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'tenant_id',
        'rating_overall',
        'rating_light',
        'rating_water',
        'rating_security',
        'rating_maintenance',
        'comment',
        'is_verified',
    ];

    protected $casts = [
        'rating_overall' => 'integer',
        'rating_light' => 'integer',
        'rating_water' => 'integer',
        'rating_security' => 'integer',
        'rating_maintenance' => 'integer',
        'is_verified' => 'boolean',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }
}
