<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockIn extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 
        'supplier_id', 
        'quantity', 
        'pack_quantity',
        'unit_price', 
        'total_price', 
        'entry_date', 
        'notes', 
        'user_id'
    ];

    protected $casts = [
        'entry_date' => 'date',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    // Relations
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}