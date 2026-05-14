<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'presentation_id',
        'quantity', 'unit_price', 'subtotal', 'notes', 'status',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'subtotal'   => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function presentation()
    {
        return $this->belongsTo(Presentation::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pendiente'      => 'bg-secondary',
            'en_preparacion' => 'bg-warning text-dark',
            'listo'          => 'bg-success',
            'entregado'      => 'bg-primary',
            default          => 'bg-secondary',
        };
    }
}
