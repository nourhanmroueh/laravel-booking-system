<?php

namespace Database\Seeders;

use App\Models\Staff;
use App\Models\Service;
use Illuminate\Database\Seeder;

class StaffServicesSeeder extends Seeder
{
    public function run(): void
    {
        $services = Service::all();

        Staff::all()->each(function ($staff) use ($services) {
            // Each staff handles 2–3 services
            $staff->services()->sync(
                $services->random(rand(2, 3))->pluck('id')->toArray()
            );
        });
    }
}
