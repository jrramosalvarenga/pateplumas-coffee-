<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'description', 'base_price', 'image', 'available', 'active', 'sort_order'];

    protected $appends = ['image_url'];

    protected $casts = [
        'base_price' => 'decimal:2',
        'available'  => 'boolean',
        'active'     => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function presentations()
    {
        return $this->belongsToMany(Presentation::class, 'product_presentations')
            ->withPivot('price', 'active')
            ->wherePivot('active', true);
    }

    public function productPresentations()
    {
        return $this->hasMany(ProductPresentation::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('images/no-product.png');
    }
}
