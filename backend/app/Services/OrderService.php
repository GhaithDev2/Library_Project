<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    // إنشاء طلب استعارة جديد
    public function createOrder(User $user, array $data): Order
    {
        $order = DB::transaction(function () use ($user, $data) {

            // جمع الكميات المطلوبة من كل كتاب
            $required = [];

            foreach ($data['items'] as $item) {
                $bookId = $item['book_id'];

                $required[$bookId] =
                    ($required[$bookId] ?? 0) + $item['quantity'];
            }

            // جلب الكتب وقفل سجلاتها أثناء العملية
            $books = Book::whereIn('id', array_keys($required))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // التأكد من توفر الكميات
            foreach ($required as $bookId => $quantity) {
                $book = $books->get($bookId);

                if (!$book || $book->quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "الكمية المطلوبة من الكتاب رقم {$bookId} غير متوفرة."
                    ]);
                }
            }

            // إنشاء الطلب
            $order = Order::create([
                'user_id' => $user->id,
                'location' => $data['location'],
                'payment_info' => $data['payment_info'],
            ]);

            // إضافة الكتب إلى الطلب
            foreach ($data['items'] as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $item['book_id'],
                    'quantity' => $item['quantity'],
                    'return_date' => $item['return_date'],
                ]);
            }

            return $order->load('items.book', 'user');
        });

        // إشعار صاحب المكتبة بوجود طلب جديد
        User::where('type', 'Admin')->get()->each(
            function (User $owner) use ($order) {
                $owner->notify(new NewOrderNotification($order));
            }
        );

        return $order;
    }


    // تغيير حالة الطلب
    public function changeStatus(
        Order $order,
        string $nextStatus,
        User $actor
    ): Order {

        return DB::transaction(function () use (
            $order,
            $nextStatus,
            $actor
        ) {

            // قفل الطلب أثناء تعديل حالته
            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // التحقق من صلاحيات المستخدم
            if ($actor->isOwner()) {

                // صاحب المكتبة يستطيع إرسال الطلب
                if ($nextStatus !== Order::STATUS_SENT) {
                    throw new AuthorizationException(
                        'لا تملك صلاحية تنفيذ هذا التغيير.'
                    );
                }

            } else {

                // المستعير يستطيع تأكيد استلام طلبه فقط
                if (
                    $order->user_id !== $actor->id ||
                    $nextStatus !== Order::STATUS_RECEIVED
                ) {
                    throw new AuthorizationException(
                        'لا تملك صلاحية تنفيذ هذا التغيير.'
                    );
                }
            }

            // التأكد من أن الانتقال بين الحالات مسموح
            if (!$order->canMoveTo($nextStatus)) {
                throw ValidationException::withMessages([
                    'status' => 'تغيير حالة الطلب غير مسموح.'
                ]);
            }

            // إنقاص المخزون عند إرسال الطلب
            if (
                $nextStatus === Order::STATUS_SENT &&
                !$order->stock_deducted
            ) {

                $items = OrderItem::where('order_id', $order->id)
                    ->get();

                // جمع الكميات المطلوبة من كل كتاب
                $required = [];

                foreach ($items as $item) {
                    $bookId = $item->book_id;

                    $required[$bookId] =
                        ($required[$bookId] ?? 0) + $item->quantity;
                }

                // قفل الكتب أثناء فحص وإنقاص المخزون
                $books = Book::whereIn('id', array_keys($required))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                // التأكد من توفر جميع الكميات قبل الخصم
                foreach ($required as $bookId => $quantity) {
                    $book = $books->get($bookId);

                    if (!$book || $book->quantity < $quantity) {
                        throw ValidationException::withMessages([
                            'stock' => "الكمية المتوفرة من الكتاب رقم {$bookId} غير كافية."
                        ]);
                    }
                }

                // إنقاص الكميات من المخزون
                foreach ($required as $bookId => $quantity) {
                    $books->get($bookId)->decrement(
                        'quantity',
                        $quantity
                    );
                }

                // تسجيل أن المخزون تم إنقاصه
                $order->stock_deducted = true;
            }

            // حفظ الحالة الجديدة
            $order->status = $nextStatus;
            $order->save();

            return $order->load('items.book', 'user');
        });
    }


    // تغيير حالة الدفع
    public function changePayment(
        Order $order,
        string $paymentStatus,
        User $actor
    ): Order {

        if (!$actor->isOwner()) {
            throw new AuthorizationException(
                'فقط صاحب المكتبة يستطيع تغيير حالة الدفع.'
            );
        }

        if (!in_array($paymentStatus, [
            Order::PAYMENT_PAID,
            Order::PAYMENT_UNPAID
        ], true)) {
            throw ValidationException::withMessages([
                'payment_status' => 'حالة الدفع غير صحيحة.'
            ]);
        }

        $order->payment_status = $paymentStatus;
        $order->save();

        return $order;
    }
}
