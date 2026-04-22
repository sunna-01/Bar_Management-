<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 
        'current_stock', 
        'threshold', 
        'is_read'
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    // Relation
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}