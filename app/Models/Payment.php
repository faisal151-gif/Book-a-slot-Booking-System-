<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'booking_id', 'tran_id', 'val_id', 'bank_tran_id', 'amount', 'currency',
        'status', 'payment_method', 'gateway_response', 'paid_at',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'gateway_response' => 'array', 'paid_at' => 'datetime'];
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
