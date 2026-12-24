<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    // حالات الطلب
    const STATUS_PREPARING = 'preparing'; // قيد التحضير
    const STATUS_SENT      = 'sent';      // تم الإرسال
    const STATUS_RECEIVED  = 'received';  // مستلمة
    const STATUS_REJECTED  = 'rejected';  // مؤقتاً لحد ما نسأل زميلك
    const STATUS_CANCELLED = 'cancelled'; // مؤقتاً لحد ما نسأل زميلك

    // حالات الدفع
    const PAYMENT_UNPAID = 'unpaid'; // غير مدفوع
    const PAYMENT_PAID   = 'paid';   // مدفوع

    // الانتقالات المسموحة (rejected و cancelled ما إلهم انتقالات هلق)
    const ALLOWED_TRANSITIONS = [
        self::STATUS_PREPARING => [self::STATUS_SENT],
        self::STATUS_SENT      => [self::STATUS_RECEIVED],
        self::STATUS_RECEIVED  => [],
        self::STATUS_REJECTED  => [],
        self::STATUS_CANCELLED => [],
    ];

    protected $fillable = [
        'user_id',
        'name',
        'status',
        'payment_status',
        'location',
        'payment_info',
        'stock_deducted',
    ];

    protected function casts(): array
    {
        return [
            'stock_deducted' => 'boolean',
            'name'           => 'array', // لأنه عمود json، ممكن نشيله لاحقاً
        ];
    }

    public function canMoveTo(string $next): bool
    {
        return in_array($next, self::ALLOWED_TRANSITIONS[$this->status] ?? [], true);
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