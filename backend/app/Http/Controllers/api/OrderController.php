<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\OrderService;
use App\Services\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private OrderService $orderService,
        private WalletService $walletService
    ) {}

    /**
     * عرض طلبيات المستعير.
     */
    public function index(Request $request): JsonResponse
    {
        $orders = $request->user()
            ->orders()
            ->with('items.book')
            ->latest()
            ->paginate(5);

        return response()->json([
            'orders' => $orders,
        ]);
    }

    /**
     * إنشاء طلبية جديدة.
     */
    public function store(StoreOrderRequest $request): JsonResponse
    {
        $order = $this->orderService->createOrder(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'message' => 'Order created successfully.',
            'order' => $order,
        ], 201);
    }

    /**
     * عرض تفاصيل طلبية للمستعير.
     */
    public function show(Request $request, Order $order): JsonResponse
    {
        abort_unless(
            $order->user_id === $request->user()->id,
            403
        );

        return response()->json([
            'order' => $order->load('items.book'),
        ]);
    }

    /**
     * عرض جميع الطلبيات لصاحب المكتبة.
     */
    public function ownerIndex(Request $request): JsonResponse
    {
        abort_unless($request->user()->isOwner(), 403);

        $orders = Order::with(['user', 'items.book'])
            ->latest()
            ->paginate(15);

        return response()->json([
            'orders' => $orders,
        ]);
    }

    /**
     * تغيير حالة الطلبية بواسطة صاحب المكتبة.
     */
    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        abort_unless($request->user()->isOwner(), 403);

        $data = $request->validate([
            'status' => [
                'required',
                'string',
                'in:sent,received',
            ],
        ]);

        $order = $this->orderService->changeStatus(
            $order,
            $data['status'],
            $request->user()
        );

        return response()->json([
            'message' => 'Order status updated successfully.',
            'order' => $order,
        ]);
    }

    /**
     * دفع الطلبية من محفظة المستعير.
     */
    public function pay(Request $request, Order $order): JsonResponse
    {
        $order = $this->walletService->payOrder(
            $request->user(),
            $order
        );

        return response()->json([
            'message' => 'Order paid successfully.',
            'order' => $order,
            'currency' => 'USD',
        ]);
    }

    /**
     * إلغاء كتاب من الطلبية قبل الدفع.
     */
    public function cancelItem(
        Request $request,
        Order $order,
        OrderItem $item
    ): JsonResponse {
        $order = $this->orderService->cancelItem(
            $request->user(),
            $order,
            $item
        );

        return response()->json([
            'message' => 'Order item cancelled successfully.',
            'order' => $order,
        ]);
    }
}
