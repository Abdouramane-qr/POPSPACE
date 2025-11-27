<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WithdrawalController extends Controller
{
    public function __construct(private PaymentService $paymentService) {}

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:' . PaymentService::MIN_WITHDRAWAL_AMOUNT],
            'phone' => ['required', 'string', 'max:50'],
            'method' => ['required', 'in:orange_money,moov_money,wave,coris_money'],
        ]);

        try {
            $this->paymentService->requestWithdrawal($user->id, $data['amount'], $data['phone'], $data['method']);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Demande de retrait envoyée. Elle sera traitée rapidement.');
    }
}
