<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\User;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'eventorganizer_permission',
            'permission_create',
            'permission_edit',
            'permission_show',
            'permission_delete',
            'eventorganizerstaff_role',
            'role_create',
            'create_eventorganizer',
            'show_eventorganizer',
            'delete_eventorganizer',
            'edit_eventorganizer',
            'view_dashboard',
            'view_raffle',
            'view_eventorganizer',
            'view_events'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'

            ]);
        }

        // Create roles
        $role = Role::create ([
            'name' => 'Event Organizer',
            'guard_name' => 'web'

        ]);

        $role = Role::create ([
            'name' => 'Admin',
            'guard_name' => 'web'

        ]);

        $role = Role::create ([
            'name' => 'Exhibitor',
            'guard_name' => 'web'

        ]);

    }
}
