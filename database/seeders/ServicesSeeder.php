<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Breakfast',
                'duration_minutes' => 90,
                'is_active' => true,
            ],
            [
                'name' => 'Lunch',
                'duration_minutes' => 90,
                'is_active' => true,
            ],
            [
                'name' => 'Dinner',
                'duration_minutes' => 120,
                'is_active' => true,
            ],
            [
                'name' => 'Private Event',
                'duration_minutes' => 180,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
