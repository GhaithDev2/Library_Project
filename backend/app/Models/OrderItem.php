<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
     public const STATUS_ACTIVE = 'active';
     public const STATUS_CANCELLED = 'cancelled';
     protected $fillable = [
        'order_id',
        'book_id',
        'quantity',
        'return_date',
        'last_reminded_at',
        'unit_price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'return_date'      => 'date',  
            'last_reminded_at' => 'date',
            'unit_price' => 'decimal:2',
            'quantity' => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}