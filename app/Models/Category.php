<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'description', 'icon', 'color', 'active', 'sort_order'];

    protected $casts = ['active' => 'boolean'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
