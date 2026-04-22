<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Packaging extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'unit_per_pack'
    ];

    // Relation
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
