<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'cash_register_id', 'mesa_id', 'customer_id', 'user_id',
        'type', 'status', 'subtotal', 'tax_amount', 'discount', 'total', 'notes',
    ];

    protected $casts = [
        'subtotal'   => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount'   => 'decimal:2',
        'total'      => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mesa()
    {
        return $this->belongsTo(Mesa::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function cashRegister()
    {
        return $this->belongsTo(CashRegister::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public static function generateNumber(): string
    {
        $last = static::orderByDesc('id')->value('order_number');
        $num  = $last ? (intval(substr($last, 3)) + 1) : 1;
        return 'ORD' . str_pad($num, 6, '0', STR_PAD_LEFT);
    }

    public function recalculate(): void
    {
        $subtotal = $this->items()->sum('subtotal');
        $tax      = round($subtotal * 0.12, 2);
        $this->update([
            'subtotal'   => $subtotal,
            'tax_amount' => $tax,
            'total'      => $subtotal + $tax - $this->discount,
        ]);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'abierta'   => 'bg-secondary',
            'en_cocina' => 'bg-warning text-dark',
            'lista'     => 'bg-info text-dark',
            'entregada' => 'bg-primary',
            'facturada' => 'bg-success',
            'cancelada' => 'bg-danger',
            default     => 'bg-secondary',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'abierta'   => 'Abierta',
            'en_cocina' => 'En Cocina',
            'lista'     => 'Lista',
            'entregada' => 'Entregada',
            'facturada' => 'Facturada',
            'cancelada' => 'Cancelada',
            default     => $this->status,
        };
    }
}
