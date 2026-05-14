<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductPresentation extends Model
{
    public $timestamps  = false;
    protected $fillable = ['product_id', 'presentation_id', 'price', 'active'];
    protected $casts    = ['price' => 'decimal:2', 'active' => 'boolean'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function presentation()
    {
        return $this->belongsTo(Presentation::class);
    }
}
