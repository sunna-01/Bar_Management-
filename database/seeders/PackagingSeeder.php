<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackagingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('packagings')->insert([
            [
                'name' => 'Casier',
                'unit_per_pack' => 24,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Carton',
                'unit_per_pack' => 12,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bouteille',
                'unit_per_pack' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Canette',
                'unit_per_pack' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pack de 6',
                'unit_per_pack' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

