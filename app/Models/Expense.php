<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'expense_number', 'user_id', 'category', 'description',
        'supplier', 'amount', 'payment_method', 'expense_date',
        'receipt_number', 'notes',
    ];

    protected $casts = [
        'amount'       => 'decimal:2',
        'expense_date' => 'date',
    ];

    public static $categories = [
        'supermercado'     => 'Supermercado',
        'recibo_luz'       => 'Recibo de Luz',
        'recibo_agua'      => 'Recibo de Agua',
        'recibo_internet'  => 'Recibo de Internet',
        'recibo_telefono'  => 'Recibo de Teléfono',
        'alquiler'         => 'Alquiler',
        'nomina'           => 'Nómina / Salarios',
        'mantenimiento'    => 'Mantenimiento',
        'otros'            => 'Otros',
    ];

    public static $paymentMethods = [
        'efectivo'      => 'Efectivo',
        'tarjeta'       => 'Tarjeta',
        'transferencia' => 'Transferencia',
    ];

    public static $categoryIcons = [
        'supermercado'     => 'bi-cart3',
        'recibo_luz'       => 'bi-lightning-charge',
        'recibo_agua'      => 'bi-droplet',
        'recibo_internet'  => 'bi-wifi',
        'recibo_telefono'  => 'bi-telephone',
        'alquiler'         => 'bi-house',
        'nomina'           => 'bi-people',
        'mantenimiento'    => 'bi-tools',
        'otros'            => 'bi-three-dots',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::$categories[$this->category] ?? $this->category;
    }

    public function getCategoryIconAttribute(): string
    {
        return self::$categoryIcons[$this->category] ?? 'bi-tag';
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return self::$paymentMethods[$this->payment_method] ?? $this->payment_method;
    }

    public static function generateNumber(): string
    {
        $last = self::max('id') ?? 0;
        return 'GAS-' . str_pad($last + 1, 4, '0', STR_PAD_LEFT);
    }
}
