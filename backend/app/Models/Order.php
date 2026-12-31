<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    // حالات الطلبية.
    public const STATUS_PREPARING = 'preparing';
    public const STATUS_SENT = 'sent';
    public const STATUS_RECEIVED = 'received';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CANCELLED = 'cancelled';

    // حالات الدفع.
    public const PAYMENT_UNPAID = 'unpaid';
    public const PAYMENT_PAID = 'paid';

    // الانتقالات المسموحة بين الحالات.
    public const ALLOWED_TRANSITIONS = [
        self::STATUS_PREPARING => [
            self::STATUS_SENT,
        ],

        self::STATUS_SENT => [
            self::STATUS_RECEIVED,
        ],

        self::STATUS_RECEIVED => [],
        self::STATUS_REJECTED => [],
        self::STATUS_CANCELLED => [],
    ];

    protected $fillable = [
        'user_id',
        'name',
        'status',
        'payment_status',
        'location',
        'stock_deducted',
    ];

    protected $appends = [
        'total',
    ];

    protected function casts(): array
    {
        return [
            'stock_deducted' => 'boolean',
            'name' => 'array',
        ];
    }

    /**
     * حساب إجمالي الطلبية بالدولار.
     * يتم احتساب الكتب الفعالة فقط.
     */
    public function getTotalAttribute(): string
    {
        $items = $this->relationLoaded('items')
            ? $this->items
            : $this->items()
                ->where('status', OrderItem::STATUS_ACTIVE)
                ->get();

        $totalCents = 0;

        foreach ($items as $item) {
            if ($item->status !== OrderItem::STATUS_ACTIVE) {
                continue;
            }

            $price = (string) $item->unit_price;
            $parts = explode('.', $price);

            $whole = (int) $parts[0];

            $decimal = isset($parts[1])
                ? (int) str_pad(substr($parts[1], 0, 2), 2, '0')
                : 0;

            $priceCents = ($whole * 100) + $decimal;

            $totalCents += $priceCents * $item->quantity;
        }

        return number_format($totalCents / 100, 2, '.', '');
    }

    /**
     * التحقق من إمكانية الانتقال للحالة الجديدة.
     */
    public function canMoveTo(string $next): bool
    {
        return in_array(
            $next,
            self::ALLOWED_TRANSITIONS[$this->status] ?? [],
            true
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}