<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenantScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'phone',
        'punctuality_score',
        'care_score',
        'trust_score',
        'notes',
    ];

    protected $casts = [
        'punctuality_score' => 'decimal:2',
        'care_score' => 'decimal:2',
        'trust_score' => 'decimal:2',
    ];

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }
}
