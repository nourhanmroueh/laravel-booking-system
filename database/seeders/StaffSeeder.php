<?php

namespace Database\Seeders;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $staffUsers = User::whereHas('roles', function ($q) {
            $q->where('name', 'staff');
        })->get();

        foreach ($staffUsers as $user) {
            Staff::firstOrCreate([
                'user_id' => $user->id,
            ], [
                'is_active' => true,
            ]);
        }
    }
}
