<?php

namespace Database\Seeders;

use App\Models\Staff;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TimeSlotsSeeder extends Seeder
{
    public function run(): void
    {
        $dates = collect(range(0, 6))
            ->map(fn ($i) => Carbon::today()->addDays($i)->toDateString());

        $slots = [
            ['09:00', '11:00'],
            ['12:00', '14:00'],
            ['18:00', '20:00'],
            ['20:00', '22:00'],
        ];

        foreach (Staff::all() as $staff) {
            foreach ($dates as $date) {
                foreach ($slots as [$start, $end]) {
                    TimeSlot::create([
                        'staff_id' => $staff->id,
                        'date' => $date,
                        'start_time' => $start,
                        'end_time' => $end,
                        'is_available' => true,
                    ]);
                }
            }
        }
    }
}
