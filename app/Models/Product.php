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
            // Déclencher la synchronisation des notifications
            \Artisan::call('notifications:sync-stock');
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
