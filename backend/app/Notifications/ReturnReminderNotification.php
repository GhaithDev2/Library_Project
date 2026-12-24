<?php

namespace App\Notifications;

use App\Models\OrderItem;
use Illuminate\Notifications\Notification;

class ReturnReminderNotification extends Notification
{
    public function __construct(private OrderItem $item, private int $daysLeft) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $bookName = $this->bookName();

        return [
            'type'        => 'return_reminder',
            'order_id'    => $this->item->order_id,
            'book_name'   => $bookName,
            'days_left'   => $this->daysLeft,
            'return_date' => $this->item->return_date->toDateString(),
            'message'     => $this->daysLeft === 0
                ? "اليوم آخر موعد لإرجاع الكتاب: {$bookName}"
                : "باقي {$this->daysLeft} يوم لإرجاع الكتاب: {$bookName}",
        ];
    }

    // اسم الكتاب كنص (مخزّن JSON بلغتين عند زميلك)
    private function bookName(): string
    {
        $name = $this->item->book->name;

        if (is_string($name)) {
            $decoded = json_decode($name, true);
            $name = is_array($decoded) ? $decoded : $name;
        }

        if (is_array($name)) {
            return $name[app()->getLocale()] ?? (string) reset($name);
        }

        return (string) $name;
    }
}