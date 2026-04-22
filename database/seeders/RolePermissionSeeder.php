<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Réinitialiser le cache des permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

       
        // 1. CRÉATION DES PERMISSIONS (avec vérification)
    
        
        $permissions = [
            // Produits
            'view products', 'create products', 'edit products', 'delete products',
            // Fournisseurs
            'view suppliers', 'create suppliers', 'edit suppliers', 'delete suppliers',
            // Entrées de stock
            'view stock_ins', 'create stock_ins', 'edit stock_ins', 'delete stock_ins',
            // Ventes
            'view sales', 'create sales', 'edit sales', 'delete sales',
            // Inventaire
            'view inventories', 'create inventories', 'edit inventories', 'delete inventories',
            // Rapports
            'view reports', 'export reports',
            // Utilisateurs
            'view users', 'create users', 'edit users', 'delete users',
            // Tableau de bord
            'view dashboard',
            // Alertes
            'view alerts',
        ];

        foreach ($permissions as $permission) {
            // Vérifier si la permission existe déjà avant de la créer
            if (!Permission::where('name', $permission)->exists()) {
                Permission::create(['name' => $permission]);
            }
        }

        
        // 2. CRÉATION DES RÔLES (avec vérification)
        
        
        // Rôle ADMIN
        $admin = Role::firstOrCreate(['name' => 'admin']);
        // Donner toutes les permissions à admin
        $admin->syncPermissions(Permission::all());
        
        // Rôle GÉRANT
        $gerant = Role::firstOrCreate(['name' => 'gerant']);
        $gerantPermissions = [
            'view products', 'create products', 'edit products',
            'view suppliers', 'create suppliers', 'edit suppliers',
            'view stock_ins', 'create stock_ins', 'edit stock_ins',
            'view sales', 'create sales',
            'view inventories', 'create inventories', 'edit inventories',
            'view reports', 'export reports',
            'view dashboard',
            'view alerts',
        ];
        $gerant->syncPermissions($gerantPermissions);
        
        // Rôle CAISSIER
        $caissier = Role::firstOrCreate(['name' => 'caissier']);
        $caissierPermissions = [
            'view products',
            'view sales', 'create sales',
            'view dashboard',
        ];
        $caissier->syncPermissions($caissierPermissions);
        
       
        // 3. ASSIGNER LES RÔLES AUX UTILISATEURS
        
        
        // Admin
        $adminUser = User::where('email', 'admin@bar.com')->first();
        if ($adminUser && !$adminUser->hasRole('admin')) {
            $adminUser->assignRole('admin');
        }
        
        // Gérant
        $gerantUser = User::where('email', 'gerant@bar.com')->first();
        if ($gerantUser && !$gerantUser->hasRole('gerant')) {
            $gerantUser->assignRole('gerant');
        }
        
        // Caissiers
        $caissierUser = User::where('email', 'caissier@bar.com')->first();
        if ($caissierUser && !$caissierUser->hasRole('caissier')) {
            $caissierUser->assignRole('caissier');
        }
        
        $marieUser = User::where('email', 'marie@bar.com')->first();
        if ($marieUser && !$marieUser->hasRole('caissier')) {
            $marieUser->assignRole('caissier');
        }
    }
}