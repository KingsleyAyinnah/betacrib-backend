<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Escrow extends Model
{
    use HasFactory;

    protected $fillable = [
        'lease_id',
        'transaction_id',
        'amount',
        'status',
        'release_percent',
        'release_pin',
        'inspected_at',
        'released_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'release_percent' => 'decimal:2',
        'inspected_at' => 'datetime',
        'released_at' => 'datetime',
    ];

    public function lease()
    {
        return $this->belongsTo(Lease::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
