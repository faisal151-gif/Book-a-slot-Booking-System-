<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TimeSlotController extends Controller
{
    public function index(Request $request)
    {
        $query = TimeSlot::with('service')->withCount('activeBookings');

        if ($request->filled('service')) {
            $query->where('service_id', $request->integer('service'));
        }
        if ($request->filled('date')) {
            $query->whereDate('slot_date', $request->date('date'));
        } else {
            $query->whereDate('slot_date', '>=', Carbon::today());
        }
        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $slots = $query->orderBy('slot_date')->orderBy('start_time')->paginate(15)->withQueryString();
        $services = Service::orderBy('name')->get();

        return view('admin.slots.index', compact('slots', 'services'));
    }

    public function create()
    {
        $slot = new TimeSlot(['slot_date' => Carbon::tomorrow(), 'start_time' => '10:00', 'end_time' => '10:30', 'capacity' => 1]);

        return view('admin.slots.form', ['slot' => $slot, 'services' => Service::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'slot_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'repeat_days' => ['nullable', 'integer', 'min:1', 'max:30'],
        ]);

        $created = 0;
        $skipped = 0;
        $date = Carbon::parse($data['slot_date']);
        $repeat = $data['repeat_days'] ?? 1;
        $skipWeekend = $request->boolean('skip_weekend');

        for ($i = 0; $i < $repeat; $i++) {
            $day = $date->copy()->addDays($i);
            if ($skipWeekend && ($day->isFriday() || $day->isSaturday())) {
                continue;
            }
            // skip if this slot already exists
            $exists = TimeSlot::where('service_id', $data['service_id'])
                ->whereDate('slot_date', $day)->where('start_time', $data['start_time'])->exists();
            if ($exists) {
                $skipped++;
                continue;
            }
            TimeSlot::create([
                'service_id' => $data['service_id'],
                'created_by' => $request->user('admin')->id,
                'slot_date' => $day->toDateString(),
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'capacity' => $data['capacity'],
                'status' => 'open',
            ]);
            $created++;
        }

        $msg = "$created slot(s) created." . ($skipped ? " $skipped skipped because they already exist." : '');

        return redirect()->route('admin.slots.index', ['service' => $data['service_id']])->with($created ? 'success' : 'error', $msg);
    }

    public function edit(TimeSlot $slot)
    {
        if ($slot->status === 'cancelled') {
            return redirect()->route('admin.slots.index')->with('error', 'A cancelled slot cannot be edited.');
        }
        $slot->loadCount('activeBookings');

        return view('admin.slots.form', ['slot' => $slot, 'services' => Service::orderBy('name')->get()]);
    }

    public function update(Request $request, TimeSlot $slot)
    {
        if ($slot->status === 'cancelled') {
            return redirect()->route('admin.slots.index')->with('error', 'A cancelled slot cannot be edited.');
        }
        $booked = $slot->activeBookings()->count();

        $data = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'slot_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'capacity' => ['required', 'integer', 'min:' . max(1, $booked), 'max:100'],
            'status' => ['required', 'in:open,closed'],
        ], [
            'capacity.min' => "Capacity cannot be lower than the $booked booking(s) already made.",
        ]);

        $duplicate = TimeSlot::where('service_id', $data['service_id'])->whereDate('slot_date', $data['slot_date'])
            ->where('start_time', $data['start_time'])->whereKeyNot($slot->id)->exists();
        if ($duplicate) {
            return back()->withInput()->withErrors(['start_time' => 'This service already has a slot at that date and time.']);
        }

        $slot->update($data);

        return redirect()->route('admin.slots.index')->with('success', 'Slot updated.');
    }

    public function cancel(TimeSlot $slot)
    {
        $affected = DB::transaction(function () use ($slot) {
            $slot->update(['status' => 'cancelled']);

            return $slot->activeBookings()->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancel_reason' => 'Slot cancelled by admin',
            ]);
        });

        return back()->with('success', 'Slot cancelled.' . ($affected ? " $affected booking(s) were cancelled too." : ''));
    }
}
