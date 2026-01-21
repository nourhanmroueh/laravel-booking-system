<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin User',
                'email' => 'admin@demo.com',
                'role' => 'admin',
            ],
            [
                'name' => 'Marc',
                'email' => 'marc@demo.com',
                'role' => 'staff',
            ],
            [
                'name' => 'Lina',
                'email' => 'lina@demo.com',
                'role' => 'staff',
            ],
            [
                'name' => 'Sarah',
                'email' => 'sarah@demo.com',
                'role' => 'staff',
            ],
            [
                'name' => 'Client A',
                'email' => 'clienta@demo.com',
                'role' => 'viewer',
            ],
            [
                'name' => 'Client B',
                'email' => 'clientb@demo.com',
                'role' => 'viewer',
            ],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                ]
            );

            $role = Role::where('name', $data['role'])->first();

            if ($role && ! $user->roles()->where('roles.id', $role->id)->exists()) {
    $user->roles()->attach($role->id, [
        'user_type' => \App\Models\User::class,
    ]);
}

        }
    }
}
