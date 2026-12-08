<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\TimeSlot;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $today = Carbon::today();

        $stats = [
            'today' => Booking::where('status', 'confirmed')
                ->whereHas('timeSlot', fn ($q) => $q->whereDate('slot_date', $today))->count(),
            'upcoming' => Booking::where('status', 'confirmed')
                ->whereHas('timeSlot', fn ($q) => $q->whereDate('slot_date', '>=', $today))->count(),
            'open_slots' => TimeSlot::where('status', 'open')
                ->whereDate('slot_date', '>=', $today)->whereDate('slot_date', '<=', $today->copy()->addDays(6))->count(),
            'customers' => User::count(),
        ];

        $upcoming = Booking::with(['user', 'timeSlot.service'])
            ->where('bookings.status', 'confirmed')
            ->join('time_slots', 'time_slots.id', '=', 'bookings.time_slot_id')
            ->whereDate('time_slots.slot_date', '>=', $today)
            ->orderBy('time_slots.slot_date')->orderBy('time_slots.start_time')
            ->select('bookings.*')
            ->limit(10)->get();

        return view('admin.dashboard', compact('stats', 'upcoming'));
    }
}
