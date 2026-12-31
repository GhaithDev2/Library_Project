<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class WalletController extends Controller
{
    public function __construct(
        private WalletService $walletService
    ) {}

    // عرض محفظة المستعير ورصيده.
    public function show(Request $request): JsonResponse
    {
        $wallet = $request->user()
            ->wallet()
            ->firstOrCreate(
                [],
                ['balance' => 0]
            );

        return response()->json([
            'wallet' => $wallet,
            'currency' => 'USD',
        ]);
    }

    // عرض سجل عمليات المحفظة.
    public function transactions(Request $request): JsonResponse
    {
        $wallet = $request->user()
            ->wallet()
            ->firstOrCreate(
                [],
                ['balance' => 0]
            );

        $transactions = $wallet->transactions()
            ->with('creator')
            ->latest()
            ->paginate(5);

        return response()->json([
            'transactions' => $transactions,
            'currency' => 'USD',
        ]);
    }

    // شحن محفظة مستعير بواسطة الأدمن.
    public function deposit(
        Request $request,
        User $user
    ): JsonResponse {

        abort_unless($request->user()->isOwner(), 403);

        if ($user->type !== 'Customer') {
            throw ValidationException::withMessages([
                'user' => 'The selected user is not a customer.',
            ]);
        }

        $data = $request->validate([
            'amount' => [
                'required',
                'numeric',
                'decimal:0,2',
                'gt:0',
            ],
        ]);

        $wallet = $this->walletService->deposit(
            $request->user(),
            $user,
            $data['amount']
        );

        return response()->json([
            'message' => 'Wallet charged successfully.',
            'wallet' => $wallet,
            'currency' => 'USD',
        ]);
    }
}
