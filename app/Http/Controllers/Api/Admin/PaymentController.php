<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\PaymentRequest;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    protected PaymentService $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Get pending earnings to approve
     */
    public function pendingEarnings(): JsonResponse
    {
        try {
            $earnings = Payment::with(['user.profile', 'collaboration.opportunity'])
                ->where('type', 'earning')
                ->where('status', 'pending')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'earnings' => $earnings
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la récupération des gains',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Approve earnings
     */
    public function approveEarnings(string $paymentId): JsonResponse
    {
        try {
            $admin = Auth::user();
            $balance = $this->paymentService->approveEarnings($paymentId, $admin->id);

            return response()->json([
                'message' => 'Gains approuvés et ajoutés au solde',
                'balance' => $balance
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de l\'approbation',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get pending withdrawal requests
     */
    public function pendingWithdrawals(): JsonResponse
    {
        try {
            $requests = PaymentRequest::with(['user.profile'])
                ->where('status', 'pending')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'requests' => $requests
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la récupération des demandes',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Process withdrawal request (approve or reject)
     */
    public function processWithdrawal(Request $request, string $requestId): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'approved' => 'required|boolean',
                'rejection_reason' => 'required_if:approved,false|string|max:500',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation échouée',
                    'errors' => $validator->errors()
                ], 422);
            }

            $admin = Auth::user();

            $paymentRequest = $this->paymentService->processWithdrawal(
                $requestId,
                $admin->id,
                $request->boolean('approved'),
                $request->rejection_reason
            );

            $message = $request->boolean('approved')
                ? 'Demande approuvée et paiement effectué'
                : 'Demande rejetée';

            return response()->json([
                'message' => $message,
                'request' => $paymentRequest
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors du traitement',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get all payments (history)
     */
    public function allPayments(Request $request): JsonResponse
    {
        try {
            $query = Payment::with(['user.profile', 'collaboration.opportunity']);

            // Filter by type
            if ($request->has('type')) {
                $query->where('type', $request->type);
            }

            // Filter by status
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            // Filter by user
            if ($request->has('user_id')) {
                $query->where('user_id', $request->user_id);
            }

            $payments = $query->orderBy('created_at', 'desc')
                ->paginate($request->get('per_page', 20));

            return response()->json($payments);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la récupération de l\'historique',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get payment statistics for admin dashboard
     */
    public function paymentStats(): JsonResponse
    {
        try {
            $stats = [
                'total_paid' => Payment::where('status', 'completed')
                    ->sum('amount'),
                'pending_amount' => Payment::where('status', 'pending')
                    ->sum('amount'),
                'this_month' => Payment::where('status', 'completed')
                    ->whereMonth('completed_at', now()->month)
                    ->whereYear('completed_at', now()->year)
                    ->sum('amount'),
                'total_users_paid' => Payment::where('status', 'completed')
                    ->distinct('user_id')
                    ->count('user_id'),
                'pending_earnings_count' => Payment::where('type', 'earning')
                    ->where('status', 'pending')
                    ->count(),
                'pending_withdrawals_count' => PaymentRequest::where('status', 'pending')
                    ->count(),
                'total_withdrawn' => Payment::where('type', 'withdrawal')
                    ->where('status', 'completed')
                    ->sum('amount'),
            ];

            return response()->json([
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors du calcul des statistiques',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
