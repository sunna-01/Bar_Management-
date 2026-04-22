<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name', 
        'email', 
        'password', 
        'role', 
        'phone', 
        'address'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    // Relations
    public function stockIns()
    {
        return $this->hasMany(StockIn::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }

    // Vérification des rôles
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isManager()
    {
        return $this->role === 'gerant';
    }

    public function isCashier()
    {
        return $this->role === 'caissier';
    }

        public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}