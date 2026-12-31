<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WalletService
{
    /**
     * شحن محفظة المستعير بواسطة الأدمن.
     */
    public function deposit(User $admin, User $customer, string|int|float $amount): Wallet
    {
        if (!$admin->isOwner()) {
            abort(403, 'Only the admin can deposit money.');
        }

        if ($customer->type !== 'Customer') {
            throw ValidationException::withMessages([
                'customer' => 'The selected user is not a customer.',
            ]);
        }

        $cents = $this->toCents($amount);

        if ($cents <= 0) {
            throw ValidationException::withMessages([
                'amount' => 'The deposit amount must be greater than zero.',
            ]);
        }

        return DB::transaction(function () use ($admin, $customer, $cents) {

            User::whereKey($customer->id)
                ->lockForUpdate()
                ->firstOrFail();

            $wallet = Wallet::firstOrCreate(
                ['user_id' => $customer->id],
                ['balance' => 0]
            );

            $wallet = Wallet::whereKey($wallet->id)
                ->lockForUpdate()
                ->firstOrFail();

            $balanceBefore = $this->toCents($wallet->balance);
            $balanceAfter = $balanceBefore + $cents;

            $wallet->update([
                'balance' => $this->formatAmount($balanceAfter),
            ]);

            $wallet->transactions()->create([
                'created_by' => $admin->id,
                'type' => WalletTransaction::TYPE_DEPOSIT,
                'amount' => $this->formatAmount($cents),
                'balance_before' => $this->formatAmount($balanceBefore),
                'balance_after' => $this->formatAmount($balanceAfter),
            ]);

            return $wallet->fresh('transactions');
        });
    }

    /**
     * دفع قيمة الطلبية كاملة من محفظة المستعير.
     */
    public function payOrder(User $customer, Order $order): Order
    {
        if ($customer->type !== 'Customer') {
            abort(403, 'Only customers can pay for orders.');
        }

        return DB::transaction(function () use ($customer, $order) {

            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->user_id !== $customer->id) {
                abort(403, 'You cannot pay for this order.');
            }

            if ($lockedOrder->payment_status === Order::PAYMENT_PAID) {
                throw ValidationException::withMessages([
                    'order' => 'This order has already been paid.',
                ]);
            }

            if ($lockedOrder->status !== Order::STATUS_PREPARING) {
                throw ValidationException::withMessages([
                    'order' => 'This order cannot be paid in its current status.',
                ]);
            }

            $items = $lockedOrder->items()
                ->where('status', OrderItem::STATUS_ACTIVE)
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'order' => 'There are no active books in this order.',
                ]);
            }

            $totalCents = 0;

            foreach ($items as $item) {
                $totalCents +=
                    $this->toCents($item->unit_price) * $item->quantity;
            }

            if ($totalCents <= 0) {
                throw ValidationException::withMessages([
                    'order' => 'The order total must be greater than zero.',
                ]);
            }

            $wallet = Wallet::where('user_id', $customer->id)
                ->lockForUpdate()
                ->first();

            if (!$wallet) {
                throw ValidationException::withMessages([
                    'wallet' => 'You do not have a wallet yet.',
                ]);
            }

            $balanceBefore = $this->toCents($wallet->balance);

            if ($balanceBefore < $totalCents) {
                throw ValidationException::withMessages([
                    'wallet' => 'Your wallet balance is insufficient.',
                ]);
            }

            $balanceAfter = $balanceBefore - $totalCents;

            $wallet->update([
                'balance' => $this->formatAmount($balanceAfter),
            ]);

            $wallet->transactions()->create([
                'type' => WalletTransaction::TYPE_PAYMENT,
                'order_id' => $lockedOrder->id,
                'amount' => $this->formatAmount($totalCents),
                'balance_before' => $this->formatAmount($balanceBefore),
                'balance_after' => $this->formatAmount($balanceAfter),
            ]);

            $lockedOrder->update([
                'payment_status' => Order::PAYMENT_PAID,
            ]);

            return $lockedOrder->fresh('items.book');
        });
    }

    /**
     * تحويل المبلغ إلى سنتات لتجنب أخطاء الحساب العشري.
     */
    private function toCents(string|int|float $amount): int
    {
        $amount = (string) $amount;

        if (!preg_match('/^\d+(\.\d{1,2})?$/', $amount)) {
            throw ValidationException::withMessages([
                'amount' => 'Invalid monetary amount.',
            ]);
        }

        $parts = explode('.', $amount);

        $whole = (int) $parts[0];
        $decimal = isset($parts[1])
            ? (int) str_pad($parts[1], 2, '0')
            : 0;

        return ($whole * 100) + $decimal;
    }

    /**
     * تحويل السنتات إلى مبلغ عشري.
     */
    private function formatAmount(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }
}
