<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'method',
        'amount',
        'status',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    protected function readableMethod(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->method) {
                'cash' => 'Efectivo',
                'card' => 'Tarjeta',
                'transfer' => 'Transferencia',
                default => 'Desconocido',
            }
        );
    }

    protected function formattedAmount(): Attribute
    {
        return Attribute::make(
            get: fn () => 'Bs. ' . number_format($this->amount, 2)
        );
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}