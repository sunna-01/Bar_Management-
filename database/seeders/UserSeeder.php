<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Admin Principal',
                'email' => 'admin@bar.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '699000001',
                'address' => 'Douala',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Gérant Jean',
                'email' => 'gerant@bar.com',
                'password' => Hash::make('gerant123'),
                'role' => 'gerant',
                'phone' => '699000002',
                'address' => 'Douala',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Caissier Paul',
                'email' => 'caissier@bar.com',
                'password' => Hash::make('caissier123'),
                'role' => 'caissier',
                'phone' => '699000003',
                'address' => 'Douala',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Caissier Marie',
                'email' => 'marie@bar.com',
                'password' => Hash::make('caissier123'),
                'role' => 'caissier',
                'phone' => '699000004',
                'address' => 'Douala',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}