<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class WalletController extends Controller
{
    public function __construct(private WalletService $walletService) {}

    public function deposit(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|decimal:0,2|gt:0',
        ]);

        $this->walletService->deposit(
            $request->user(),
            $user,
            $validated['amount']
        );

        return back()->with('success', 'Wallet balance updated successfully.');
    }
}