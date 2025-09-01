<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'Super Admin']);

        $admin = User::firstOrCreate([
            'id' => '1',
            'name' => 'Lebron James',
            'email' => 'lebronjames@gmail.com',
            'password' => Hash::make('password'),
            'contact_number' => '09264462307',
            'company_name' => 'Tesla',
            'is_admin' => true
        ]);

        $admin->assignRole('Super Admin');



    }
}
