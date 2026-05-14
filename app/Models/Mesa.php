<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mesa extends Model
{
    protected $fillable = ['numero', 'nombre', 'capacidad', 'estado', 'active'];
    protected $casts    = ['active' => 'boolean'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function activeOrder()
    {
        return $this->hasOne(Order::class)->whereNotIn('status', ['facturada', 'cancelada']);
    }

    public function isAvailable(): bool
    {
        return $this->estado === 'disponible';
    }
}
