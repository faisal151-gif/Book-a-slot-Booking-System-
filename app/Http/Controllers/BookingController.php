<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        $service = $services->firstWhere('id', (int) $request->query('service')) ?? $services->first();

        $days = collect(range(0, 13))->map(fn ($i) => Carbon::today()->addDays($i));

        $date = $request->query('date');
        $date = $date && strtotime($date) ? Carbon::parse($date)->startOfDay() : Carbon::today();
        if ($date->lt(Carbon::today())) {
            $date = Carbon::today();
        }

        $slots = collect();
        $countsByDay = [];
        if ($service) {
            $slots = TimeSlot::where('service_id', $service->id)
                ->whereDate('slot_date', $date)
                ->where('status', 'open')
                ->withCount('activeBookings')
                ->orderBy('start_time')
                ->get();

            $countsByDay = TimeSlot::where('service_id', $service->id)
                ->where('status', 'open')
                ->whereDate('slot_date', '>=', $days->first())
                ->whereDate('slot_date', '<=', $days->last())
                ->selectRaw('slot_date, count(*) as total')
                ->groupBy('slot_date')
                ->pluck('total', 'slot_date')
                ->mapWithKeys(fn ($total, $d) => [Carbon::parse($d)->toDateString() => $total])
                ->all();
        }

        // no date picked -> jump to first day with slots
        if (! $request->filled('date') && $slots->isEmpty() && $countsByDay) {
            $first = collect($countsByDay)->keys()->sort()->first();
            $request->session()->reflash();
            return redirect()->route('book.index', ['service' => $service->id, 'date' => $first]);
        }

        return view('book.index', compact('services', 'service', 'days', 'date', 'slots', 'countsByDay'));
    }

    public function create(TimeSlot $slot)
    {
        $slot->loadCount('activeBookings')->load('service');

        if (! $slot->isBookable()) {
            return redirect()->route('book.index', ['service' => $slot->service_id, 'date' => $slot->slot_date->toDateString()])
                ->with('error', 'Sorry, that slot is no longer available.');
        }

        return view('book.create', compact('slot'));
    }

    public function store(Request $request, TimeSlot $slot)
    {
        $data = $request->validate(['notes' => ['nullable', 'string', 'max:500']]);
        $user = $request->user();

        // lock the slot row so two people can't take the last place
        $booking = DB::transaction(function () use ($slot, $user, $data) {
            $slot = TimeSlot::whereKey($slot->id)->lockForUpdate()->firstOrFail();

            if (! $slot->isBookable()) {
                return null;
            }

            $alreadyBooked = $slot->activeBookings()->where('user_id', $user->id)->exists();
            if ($alreadyBooked) {
                return false;
            }

            // TODO M3: start as pending_payment until SSLCommerz confirms
            return Booking::create([
                'booking_ref' => Booking::newReference(),
                'user_id' => $user->id,
                'time_slot_id' => $slot->id,
                'status' => 'confirmed',
                'notes' => $data['notes'] ?? null,
                'confirmed_at' => now(),
            ]);
        });

        if ($booking === false) {
            return redirect()->route('bookings.mine')->with('error', 'You have already booked this slot.');
        }
        if ($booking === null) {
            return redirect()->route('book.index', ['service' => $slot->service_id, 'date' => $slot->slot_date->toDateString()])
                ->with('error', 'Sorry, that slot was just taken or closed. Please pick another one.');
        }

        return redirect()->route('bookings.show', $booking)->with('success', 'Booking confirmed!');
    }

    public function mine(Request $request)
    {
        $bookings = $request->user()->bookings()
            ->with('timeSlot.service')
            ->join('time_slots', 'time_slots.id', '=', 'bookings.time_slot_id')
            ->orderBy('time_slots.slot_date')
            ->orderBy('time_slots.start_time')
            ->select('bookings.*')
            ->get();

        [$upcoming, $history] = $bookings->partition(
            fn ($b) => in_array($b->status, TimeSlot::ACTIVE_BOOKING) && $b->timeSlot->startsAt()->isFuture()
        );

        return view('bookings.mine', ['upcoming' => $upcoming, 'history' => $history->reverse()]);
    }

    public function show(Request $request, Booking $booking)
    {
        $this->ensureOwner($request, $booking);
        $booking->load('timeSlot.service');

        return view('bookings.show', compact('booking'));
    }

    public function cancel(Request $request, Booking $booking)
    {
        $this->ensureOwner($request, $booking);
        $data = $request->validate(['cancel_reason' => ['nullable', 'string', 'max:255']]);

        if (! $booking->canBeCancelled()) {
            return back()->with('error', 'This booking can no longer be cancelled.');
        }

        $booking->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancel_reason' => $data['cancel_reason'] ?? 'Cancelled by customer',
        ]);

        return redirect()->route('bookings.mine')->with('success', 'Booking ' . $booking->booking_ref . ' was cancelled. The slot is free again.');
    }

    private function ensureOwner(Request $request, Booking $booking): void
    {
        abort_unless((int) $booking->user_id === (int) $request->user()->id, 403);
    }
}
