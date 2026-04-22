<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Ordre important : d'abord les tables indépendantes, puis celles avec des clés étrangères
        $this->call([
            PackagingSeeder::class,    // 1. Conditionnements
            SupplierSeeder::class,     // 2. Fournisseurs
            UserSeeder::class,         // 3. Utilisateurs
            RolePermissionSeeder::class, // 4. Rôles et permissions 
            ProductSeeder::class,      // 4. Produits (dépend des fournisseurs et conditionnements)
        ]);
    }
}