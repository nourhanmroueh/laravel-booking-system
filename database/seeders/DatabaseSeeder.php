<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        
        $this->call([
        RolesAndPermissionsSeeder::class,
        DemoUsersSeeder::class,
        ServicesSeeder::class,
        StaffSeeder::class,
        StaffServicesSeeder::class, // ✅ only once
        TimeSlotsSeeder::class,
        BookingsSeeder::class,
    ]);
    }
}
