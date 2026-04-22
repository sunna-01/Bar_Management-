<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Notification;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'packaging_id',
        'volume',
        'volume_unit',
        'purchase_price',
        'selling_price',
        'supplier_id',
        'stock_quantity',
        'alert_threshold'
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'stock_quantity' => 'integer',
    ];

    // Relations
    public function packaging()
    {
        return $this->belongsTo(Packaging::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stockIns()
    {
        return $this->hasMany(StockIn::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function inventoryItems()
    {
        return $this->hasMany(InventoryItem::class);
    }

    public function stockAlerts()
    {
        return $this->hasMany(StockAlert::class);
    }

    // Méthodes utilitaires
    public function addStock($quantity)
    {
        $this->increment('stock_quantity', $quantity);
        $this->checkAlert();
    }

    public function removeStock($quantity)
    {
        $this->decrement('stock_quantity', $quantity);
        $this->checkAlert();
    }
    public function checkAlert()
    {
        if ($this->stock_quantity <= $this->alert_threshold) {
            $users = User::whereIn('role', ['admin', 'gerant'])->get();
            
            foreach ($users as $user) {
                // Vérifier si une notification non lue existe déjà pour ce produit
                $exists = Notification::where('user_id', $user->id)
                    ->where('type', 'stock_alert')
                    ->where('title', 'Stock bas : ' . $this->name)
                    ->where('is_read', false)
                    ->exists();
                
                if (!$exists) {
                    Notification::create([
                        'user_id' => $user->id,
                        'type' => 'stock_alert',
                        'title' => 'Stock bas : ' . $this->name,
                        'message' => 'Stock restant : ' . $this->stock_quantity . ' bouteilles (Seuil: ' . $this->alert_threshold . ')',
                        'link' => route('products.index'),
                        'is_read' => false,
                    ]);
                }
            }
        }
    }

    public function getStockInPacksAttribute()
    {
        $packaging = $this->packaging;
        if ($packaging && $packaging->unit_per_pack > 0) {
            return floor($this->stock_quantity / $packaging->unit_per_pack);
        }
        return 0;
    }

    public function getRemainingBottlesAttribute()
    {
        $packaging = $this->packaging;
        if ($packaging && $packaging->unit_per_pack > 0) {
            return $this->stock_quantity % $packaging->unit_per_pack;
        }
        return $this->stock_quantity;
    }
}
