<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class MockPaymentWebhookController extends Controller
{
    public function __construct(private PaymentService $paymentService) {}

    public function __invoke(Request $request)
    {
        $this->paymentService->handleMobileMoneyCallback($request->all());

        return response()->json(['status' => 'ok']);
    }
}
