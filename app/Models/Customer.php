<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'nit', 'address', 'notes', 'active'];
    protected $casts    = ['active' => 'boolean'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
