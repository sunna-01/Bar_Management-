<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Console\Command;

class SyncStockNotifications extends Command
{
    protected $signature = 'notifications:sync-stock';
    protected $description = 'Synchronise les notifications avec l\'état réel des stocks';

    public function handle()
    {
        // 1. Supprimer toutes les anciennes notifications de stock
        Notification::where('type', 'stock_alert')->delete();
        $this->info('✓ Anciennes notifications supprimées');

        // 2. Récupérer les produits en stock bas ou rupture
        $products = Product::whereColumn('stock_quantity', '<=', 'alert_threshold')->get();
        
        if ($products->isEmpty()) {
            $this->info('Aucun produit en stock bas');
            return;
        }

        // 3. Récupérer les admins et gérants
        $users = User::whereIn('role', ['admin', 'gerant'])->get();

        // 4. Créer les nouvelles notifications
        foreach ($products as $product) {
            $status = $product->stock_quantity == 0 ? 'RUPTURE' : 'Stock bas';
            foreach ($users as $user) {
                Notification::create([
                    'user_id' => $user->id,
                    'type' => 'stock_alert',
                    'title' => $status . ' : ' . $product->name,
                    'message' => $product->name . ' - Stock: ' . $product->stock_quantity . ' / Seuil: ' . $product->alert_threshold,
                    'link' => '/products',
                    'is_read' => false,
                ]);
            }
            $this->info("✓ $status : {$product->name}");
        }

        $this->info('Synchronisation terminée');
    }
}