<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private OrderService $orderService) {}

    public function updateStatus( Request $request,Order $order ): RedirectResponse 
    {

        $validated = $request->validate([
            'status' => 'required|in:sent,received',
        ]);

        $this->orderService->changeStatus(
            $order,
            $validated['status'],
            $request->user()
        );

        return redirect()
            ->route('dashboard')
            ->with('success', 'Order status updated successfully.');
    }
             public function updatePaymentStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'payment_status' => 'required|in:paid,unpaid',
        ]);

        $this->orderService->changePaymentStatus($order, $data['payment_status']);

        return back()->with('success', 'Payment status updated.');
    }
    }


