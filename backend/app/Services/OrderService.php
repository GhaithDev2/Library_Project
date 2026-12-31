<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * إنشاء طلبية جديدة.
     */
    public function createOrder(User $customer, array $data): Order
    {
        if ($customer->type !== 'Customer') {
             abort(403, 'Only customers can create orders.');
          }
        $order = DB::transaction(function () use ($customer, $data) {

            $requestedItems = collect($data['items']);

            // جمع الكميات المطلوبة لكل كتاب للتحقق من المخزون.
            $quantities = $requestedItems
                ->groupBy('book_id')
                ->map(fn ($items) => $items->sum('quantity'));

            $books = Book::whereIn('id', $quantities->keys())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($books->count() !== $quantities->count()) {
                throw ValidationException::withMessages([
                    'items' => 'One or more books do not exist.',
                ]);
            }

            foreach ($quantities as $bookId => $quantity) {
                if ($books[$bookId]->quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Insufficient stock for book ID {$bookId}.",
                    ]);
                }
            }

            // إنشاء الطلبية.
            $order = Order::create([
                'user_id' => $customer->id,
                'location' => $data['location'],
                'status' => Order::STATUS_PREPARING,
                'payment_status' => Order::PAYMENT_UNPAID,
                'stock_deducted' => false,
            ]);

            // إنشاء تفاصيل الطلبية وحفظ سعر كل كتاب وقت الطلب.
            foreach ($requestedItems as $item) {
                $book = $books[$item['book_id']];

                $order->items()->create([
                    'book_id' => $book->id,
                    'quantity' => $item['quantity'],
                    'return_date' => $item['return_date'],
                    'unit_price' => $book->price,
                    'status' => OrderItem::STATUS_ACTIVE,
                ]);
            }

            return $order->load('items.book', 'user');
        });

        // إرسال إشعار لأصحاب المكتبة بعد حفظ الطلبية.
        User::where('type', 'Admin')
            ->get()
            ->each(function (User $admin) use ($order) {
                $admin->notify(new NewOrderNotification($order));
            });

        return $order;
    }

    /**
     * تغيير حالة الطلبية بواسطة الأدمن.
     */
    public function changeStatus(
        Order $order,
        string $nextStatus,
        User $user
    ): Order {

        if (!$user->isOwner()) {
            abort(403, 'Only the owner can change order status.');
        }

        return DB::transaction(function () use ($order, $nextStatus) {

            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$order->canMoveTo($nextStatus)) {
                throw ValidationException::withMessages([
                    'status' => 'This status transition is not allowed.',
                ]);
            }

            // لا يمكن إرسال طلبية غير مدفوعة.
            if (
                $nextStatus === Order::STATUS_SENT &&
                $order->payment_status !== Order::PAYMENT_PAID
            ) {
                throw ValidationException::withMessages([
                    'payment_status' => 'The order must be paid before sending.',
                ]);
            }

            // خصم المخزون عند الإرسال فقط.
            if (
                $nextStatus === Order::STATUS_SENT &&
                !$order->stock_deducted
            ) {
                $items = $order->items()
                    ->where('status', OrderItem::STATUS_ACTIVE)
                    ->orderBy('book_id')
                    ->get();

                $quantities = $items
                    ->groupBy('book_id')
                    ->map(fn ($items) => $items->sum('quantity'));

                $books = Book::whereIn('id', $quantities->keys())
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($quantities as $bookId => $quantity) {
                    if (
                        !isset($books[$bookId]) ||
                        $books[$bookId]->quantity < $quantity
                    ) {
                        throw ValidationException::withMessages([
                            'stock' => "Insufficient stock for book ID {$bookId}.",
                        ]);
                    }
                }

                foreach ($quantities as $bookId => $quantity) {
                    $books[$bookId]->decrement('quantity', $quantity);
                }

                $order->stock_deducted = true;
            }

            $order->status = $nextStatus;
            $order->save();

            return $order->fresh('items.book', 'user');
        });
    }
    public function changePaymentStatus(Order $order, string $status): Order
{
    return DB::transaction(function () use ($order, $status) {
        $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

        if ($order->status === Order::STATUS_CANCELLED) {
            throw ValidationException::withMessages([
                'payment_status' => 'Cancelled orders cannot be modified.',
            ]);
        }

        $paidByWallet = \App\Models\WalletTransaction::where('order_id', $order->id)
            ->where('type', \App\Models\WalletTransaction::TYPE_PAYMENT)
            ->exists();

        if ($status === Order::PAYMENT_UNPAID && $paidByWallet) {
            throw ValidationException::withMessages([
                'payment_status' => 'This order was paid from the wallet.',
            ]);
        }

        $order->update(['payment_status' => $status]);

        return $order;
    });
}

    /**
     * إلغاء كتاب من الطلبية قبل الدفع.
     */
    public function cancelItem(
        User $customer,
        Order $order,
        OrderItem $item
    ): Order {

        return DB::transaction(function () use ($customer, $order, $item) {

            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->user_id !== $customer->id) {
                abort(403, 'You cannot modify this order.');
            }

            if ($order->status !== Order::STATUS_PREPARING) {
                throw ValidationException::withMessages([
                    'order' => 'Only preparing orders can be modified.',
                ]);
            }

            if ($order->payment_status === Order::PAYMENT_PAID) {
                throw ValidationException::withMessages([
                    'order' => 'Books cannot be cancelled after payment.',
                ]);
            }

            $item = $order->items()
                ->whereKey($item->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($item->status === OrderItem::STATUS_CANCELLED) {
                throw ValidationException::withMessages([
                    'item' => 'This book has already been cancelled.',
                ]);
            }

            $item->update([
                'status' => OrderItem::STATUS_CANCELLED,
            ]);

            // إذا أُلغيَت كل الكتب، تُلغى الطلبية كاملة.
            $hasActiveItems = $order->items()
                ->where('status', OrderItem::STATUS_ACTIVE)
                ->exists();

            if (!$hasActiveItems) {
                $order->update([
                    'status' => Order::STATUS_CANCELLED,
                ]);
            }

            return $order->fresh('items.book', 'user');
        });
    }
}
