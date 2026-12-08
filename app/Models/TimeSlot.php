<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    protected $fillable = ['service_id', 'created_by', 'slot_date', 'start_time', 'end_time', 'capacity', 'status'];

    protected function casts(): array
    {
        return ['slot_date' => 'date'];
    }

    public const ACTIVE_BOOKING = ['pending_payment', 'confirmed'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function activeBookings()
    {
        return $this->hasMany(Booking::class)->whereIn('status', self::ACTIVE_BOOKING);
    }

    public function startsAt(): Carbon
    {
        return Carbon::parse($this->slot_date->format('Y-m-d') . ' ' . $this->start_time);
    }

    public function placesLeft(): int
    {
        $taken = $this->active_bookings_count ?? $this->activeBookings()->count();
        return max(0, $this->capacity - $taken);
    }

    public function isBookable(): bool
    {
        return $this->status === 'open' && $this->startsAt()->isFuture() && $this->placesLeft() > 0;
    }

    public function timeRange(): string
    {
        return Carbon::parse($this->start_time)->format('g:i A') . ' – ' . Carbon::parse($this->end_time)->format('g:i A');
    }
}
