<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $staff = Role::firstOrCreate(['name' => 'staff']);
        $viewer = Role::firstOrCreate(['name' => 'viewer']);

        // Permissions
        $permissions = [
            'view_dashboard',
            'manage_services',
            'manage_staff',
            'manage_time_slots',
            'manage_bookings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign permissions
        $admin->syncPermissions(Permission::all());

        $staff->syncPermissions([
            'view_dashboard',
            'manage_time_slots',
            'manage_bookings',
        ]);

        $viewer->syncPermissions([
            'view_dashboard',
        ]);
    }
}
