<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashRegister extends Model
{
    protected $fillable = [
        'user_id', 'closed_by', 'opening_amount', 'closing_amount',
        'expected_amount', 'difference', 'opening_notes', 'closing_notes',
        'opened_at', 'closed_at', 'status',
    ];

    protected $casts = [
        'opening_amount'  => 'decimal:2',
        'closing_amount'  => 'decimal:2',
        'expected_amount' => 'decimal:2',
        'difference'      => 'decimal:2',
        'opened_at'       => 'datetime',
        'closed_at'       => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function closedByUser()
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getTotalSalesAttribute(): float
    {
        return $this->orders()->whereIn('status', ['facturada'])->sum('total');
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }
}
