<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\ReminderRule;
use App\Models\Service;
use App\Models\TimeSlot;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::create([
            'name' => 'SlotBook Admin',
            'email' => 'admin@slotbook.test',
            'password' => 'admin12345',
        ]);

        User::create([
            'name' => 'Demo Customer',
            'email' => 'customer@slotbook.test',
            'phone' => '01700000000',
            'password' => 'customer123',
        ]);

        $services = collect([
            ['name' => 'General Consultation', 'description' => 'A 30-minute check-up with a general physician.', 'duration_minutes' => 30, 'price' => 500],
            ['name' => 'Dental Checkup', 'description' => 'Teeth cleaning and a full dental examination.', 'duration_minutes' => 45, 'price' => 800],
            ['name' => 'Physiotherapy Session', 'description' => 'One-to-one session with a physiotherapist.', 'duration_minutes' => 60, 'price' => 1200],
        ])->map(fn ($s) => Service::create($s));

        // slots for the next 14 days, fri/sat off
        $times = ['10:00', '11:00', '12:00', '14:00', '15:00', '16:00'];
        for ($d = 1; $d <= 14; $d++) {
            $date = Carbon::today()->addDays($d);
            if ($date->isFriday() || $date->isSaturday()) {
                continue;
            }
            foreach ($services as $service) {
                foreach ($times as $start) {
                    TimeSlot::create([
                        'service_id' => $service->id,
                        'created_by' => $admin->id,
                        'slot_date' => $date->toDateString(),
                        'start_time' => $start,
                        'end_time' => Carbon::parse($start)->addMinutes($service->duration_minutes)->format('H:i'),
                        'capacity' => $service->name === 'General Consultation' ? 2 : 1,
                        'status' => 'open',
                    ]);
                }
            }
        }

        ReminderRule::create(['created_by' => $admin->id, 'label' => '24 hours before', 'minutes_before' => 1440]);
        ReminderRule::create(['created_by' => $admin->id, 'label' => '1 hour before', 'minutes_before' => 60]);
    }
}
