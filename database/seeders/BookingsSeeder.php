<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Staff;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookingsSeeder extends Seeder
{
    public function run(): void
    {
        $viewer = User::whereHas('roles', fn ($q) =>
            $q->where('name', 'viewer')
        )->first();

        if (!$viewer) {
            return;
        }

        $slots = TimeSlot::where('is_available', true)->take(6)->get();
        $services = Service::all();

        foreach ($slots as $index => $slot) {
            Booking::create([
                'user_id' => $viewer->id,
                'service_id' => $services->random()->id,
                'staff_id' => $slot->staff_id,
                'time_slot_id' => $slot->id,
                'status' => collect(['pending', 'confirmed', 'cancelled'])->random(),
                'notes' => 'Table for 2 guests',
            ]);

            // Mark some slots as booked
            if ($index % 2 === 0) {
                $slot->update(['is_available' => false]);
            }
        }
    }
}
