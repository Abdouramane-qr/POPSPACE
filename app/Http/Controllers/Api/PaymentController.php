<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\PaymentRequest;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    protected PaymentService $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Get user balance
     */
    public function getBalance(): JsonResponse
    {
        try {
            $user = Auth::user();
            $balance = $this->paymentService->getUserBalance($user->id);

            return response()->json([
                'balance' => $balance
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la récupération du solde',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get earnings history
     */
    public function getEarningsHistory(): JsonResponse
    {
        try {
            $user = Auth::user();

            $earnings = Payment::with(['collaboration.opportunity'])
                ->where('user_id', $user->id)
                ->where('type', 'earning')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'data' => $earnings
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la récupération de l\'historique',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Request a withdrawal
     */
    public function requestWithdrawal(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'amount' => 'required|integer|min:5000',
                'recipient_phone' => 'required|string|regex:/^\+226[0-9]{8}$/',
            ], [
                'amount.min' => 'Le montant minimum de retrait est de 5000 FCFA',
                'recipient_phone.regex' => 'Le numéro doit être au format +226XXXXXXXX',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation échouée',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = Auth::user();

            $paymentRequest = $this->paymentService->requestWithdrawal(
                $user->id,
                $request->amount,
                $request->recipient_phone
            );

            return response()->json([
                'message' => 'Demande de retrait soumise avec succès',
                'request' => $paymentRequest
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get user's withdrawal requests
     */
    public function getWithdrawalRequests(): JsonResponse
    {
        try {
            $user = Auth::user();

            $requests = PaymentRequest::with(['payment'])
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'data' => $requests
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la récupération des demandes',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel a pending withdrawal request
     */
    public function cancelWithdrawalRequest(string $requestId): JsonResponse
    {
        try {
            $user = Auth::user();
            $request = PaymentRequest::findOrFail($requestId);

            // Check authorization
            if ($request->user_id !== $user->id) {
                return response()->json([
                    'message' => 'Non autorisé'
                ], 403);
            }

            // Only pending requests can be cancelled
            if ($request->status !== 'pending') {
                return response()->json([
                    'message' => 'Seules les demandes en attente peuvent être annulées'
                ], 400);
            }

            // Refund the amount
            $balance = $this->paymentService->getUserBalance($user->id);
            $balance->refundRejectedWithdrawal($request->amount_requested);

            // Update request status
            $request->status = 'rejected';
            $request->rejection_reason = 'Annulé par l\'utilisateur';
            $request->save();

            return response()->json([
                'message' => 'Demande de retrait annulée',
                'request' => $request->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de l\'annulation',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
