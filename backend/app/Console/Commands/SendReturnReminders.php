<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\OrderItem;
use App\Notifications\ReturnReminderNotification;
use Illuminate\Console\Command;

class SendReturnReminders extends Command
{
    protected $signature = 'orders:send-reminders {--days=3 : كم يوم قبل الموعد نبدأ نذكّر}';

    protected $description = 'إرسال إشعار للمستعير بالمدة المتبقية لإرجاع الكتاب';

    public function handle(): int
    {
        $days = (int) $this->option('days');

        if ($days < 0) {
            $this->error('عدد الأيام يجب أن يكون صفراً أو أكبر.');
            return self::FAILURE;
        }

        $today = now()->startOfDay();

        $items = OrderItem::with(['order.user', 'book'])
            ->where('status', OrderItem::STATUS_ACTIVE)
            ->whereHas('order', fn ($q) => $q->whereIn('status', [
                Order::STATUS_SENT,
                Order::STATUS_RECEIVED,
            ]))
            ->whereBetween('return_date', [
                $today->toDateString(),
                $today->copy()->addDays($days)->toDateString(),
            ])
            ->where(function ($q) use ($today) {
                $q->whereNull('last_reminded_at')
                    ->orWhere('last_reminded_at', '<', $today->toDateString());
            })
            ->get();

        foreach ($items as $item) {
            $daysLeft = (int) $today->diffInDays(
                $item->return_date->copy()->startOfDay(),
                false
            );

            $item->order->user->notify(
                new ReturnReminderNotification($item, $daysLeft)
            );

            $item->update([
                'last_reminded_at' => $today->toDateString(),
            ]);
        }

        $this->info("تم إرسال {$items->count()} تذكير.");

        return self::SUCCESS;
    }
}
