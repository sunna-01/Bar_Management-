<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('suppliers')->insert([
            [
                'name' => 'Coca-Cola Cameroon',
                'contact_person' => 'Jean Mbarga',
                'phone' => '699123456',
                'email' => 'contact@cocacola.cm',
                'address' => 'Douala, Cameroon',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Castel Cameroon',
                'contact_person' => 'Paul Nguema',
                'phone' => '699789012',
                'email' => 'contact@castel.cm',
                'address' => 'Yaoundé, Cameroon',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Distributions SABC',
                'contact_person' => 'Marie Mbida',
                'phone' => '699345678',
                'email' => 'contact@sabc.cm',
                'address' => 'Douala, Cameroon',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Eaux Minérales du Cameroun',
                'contact_person' => 'Alain Essomba',
                'phone' => '699901234',
                'email' => 'contact@emc.cm',
                'address' => 'Yaoundé, Cameroon',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
