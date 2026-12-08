<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    protected $fillable = [
        'booking_ref', 'user_id', 'time_slot_id', 'rescheduled_from_id', 'status',
        'notes', 'confirmed_at', 'cancelled_at', 'cancel_reason',
    ];

    protected function casts(): array
    {
        return ['confirmed_at' => 'datetime', 'cancelled_at' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function timeSlot()
    {
        return $this->belongsTo(TimeSlot::class);
    }

    public function rescheduledFrom()
    {
        return $this->belongsTo(Booking::class, 'rescheduled_from_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }

    public static function newReference(): string
    {
        do {
            $ref = 'BK-' . strtoupper(Str::random(6));
        } while (static::where('booking_ref', $ref)->exists());

        return $ref;
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, TimeSlot::ACTIVE_BOOKING) && $this->timeSlot->startsAt()->isFuture();
    }
}
