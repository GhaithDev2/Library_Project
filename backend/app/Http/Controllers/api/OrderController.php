<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function __construct(private OrderService $service) {}

    // طلبات المستعير الحالي فقط
    public function index(Request $request): JsonResponse
    {
        $orders = Order::with('items.book')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($orders);
    }

    // إنشاء طلب
    public function store(StoreOrderRequest $request): JsonResponse
    {
        $order = $this->service->createOrder($request->user(), $request->validated());

        return response()->json($order, 201);
    }

    // تفاصيل طلب (صاحبه أو صاحب المكتبة فقط)
    public function show(Request $request, Order $order): JsonResponse
    {
        $user = $request->user();
        abort_unless($user->isOwner() || $order->user_id === $user->id, 403);

        return response()->json($order->load('items.book', 'user'));
    }

    // تغيير حالة الطلب
    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([Order::STATUS_SENT, Order::STATUS_RECEIVED])],
        ]);

        $user = $request->user();
        abort_unless($user->isOwner() || $order->user_id === $user->id, 403);

        return response()->json($this->service->changeStatus($order, $data['status'], $user));
    }

    // كل الطلبات (صاحب المكتبة فقط)
    public function ownerIndex(Request $request): JsonResponse
    {
        abort_unless($request->user()->isOwner(), 403);

        return response()->json(Order::with('items.book', 'user')->latest()->get());
    }

    // تغيير حالة الدفع (صاحب المكتبة فقط)
    public function updatePayment(Request $request, Order $order): JsonResponse
    {
        $data = $request->validate([
            'payment_status' => ['required', Rule::in([Order::PAYMENT_UNPAID, Order::PAYMENT_PAID])],
        ]);
             $user = $request->user();

        // التأكد أن المستخدم صاحب المكتبة (Admin)
        abort_unless($user->isOwner(), 403);

        return response()->json(
            $this->service->changePayment($order, $data['payment_status'], $request->user())
        );
    }
}
