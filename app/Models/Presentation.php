<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presentation extends Model
{
    protected $fillable = ['name', 'size', 'unit', 'description', 'active'];
    protected $casts    = ['active' => 'boolean'];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_presentations')
            ->withPivot('price', 'active');
    }
}
