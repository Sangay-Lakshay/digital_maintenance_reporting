<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->insert([
            [
                'name' => 'Admin User',
                'phone' => '+1234567890',
                'password' => Hash::make('password'),
                'email' => 'admin@example.com',
                'status' => 'ACTIVE',
                'role_id' => 'Admin',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Property Manager',
                'phone' => '+1234567891',
                'password' => Hash::make('password'),
                'email' => 'manager@example.com',
                'status' => 'ACTIVE',
                'role_id' => 'Property Manager',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Contractor User',
                'phone' => '+1234567892',
                'password' => Hash::make('password'),
                'email' => 'tech@example.com',
                'status' => 'ACTIVE',
                'role_id' => 'Contractor',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Tenant User',
                'phone' => '+1234567893',
                'password' => Hash::make('password'),
                'email' => 'tenant@example.com',
                'status' => 'ACTIVE',
                'role_id' => 'Tenant',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}