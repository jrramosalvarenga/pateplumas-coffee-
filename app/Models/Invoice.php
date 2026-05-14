<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_number', 'order_id', 'user_id',
        'customer_name', 'customer_nit',
        'subtotal', 'tax_rate', 'tax_amount', 'discount', 'total',
        'payment_method', 'amount_paid', 'change_amount',
        'notes', 'printed_at',
    ];

    protected $casts = [
        'subtotal'      => 'decimal:2',
        'tax_rate'      => 'decimal:2',
        'tax_amount'    => 'decimal:2',
        'discount'      => 'decimal:2',
        'total'         => 'decimal:2',
        'amount_paid'   => 'decimal:2',
        'change_amount' => 'decimal:2',
        'printed_at'    => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function generateNumber(): string
    {
        $last = static::orderByDesc('id')->value('invoice_number');
        $num  = $last ? (intval(substr($last, 4)) + 1) : 1;
        return 'FAC-' . str_pad($num, 6, '0', STR_PAD_LEFT);
    }
}
