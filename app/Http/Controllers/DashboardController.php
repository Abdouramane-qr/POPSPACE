<?php

namespace App\Http\Controllers;

use App\Models\Opportunity;
use App\Models\Collaboration;
use App\Models\PaymentRequest;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the influencer dashboard.
     */
    public function index(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        if ($user->isParrain() || $user->isAdmin()) {
            return redirect($user->dashboardRoute());
        }

        // Empêcher l'accès au dashboard tant que le compte n'est pas activé
        if ($user->status !== 'active') {
            return Inertia::render('pending-validation', [
                'status' => $user->status,
                'email' => $user->email,
                'telephone' => $user->telephone,
            ]);
        }

        // Get user balance (create if doesn't exist)
        $balance = $user->balance()->firstOrCreate([
            'user_id' => $user->id,
        ], [
            'available_balance' => 0,
            'pending_balance' => 0,
            'total_earned' => 0,
            'total_withdrawn' => 0,
        ]);

        // Get active collaborations
        $activeCollaborations = Collaboration::where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->with(['opportunity', 'brand'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($collaboration) {
                return [
                    'id' => $collaboration->id,
                    'opportunity_title' => $collaboration->opportunity->title,
                    'brand_name' => $collaboration->brand->pseudonyme,
                    'status' => $collaboration->status,
                    'payment_amount' => $collaboration->agreed_budget,
                    'started_at' => $collaboration->started_at?->format('Y-m-d'),
                ];
            });

        // Get recent opportunities (active, not expired, user hasn't applied)
        $opportunities = Opportunity::where('status', 'active')
            ->where('deadline', '>', now())
            ->whereDoesntHave('applications', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->with('brand')
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($opportunity) {
                return [
                    'id' => $opportunity->id,
                    'title' => $opportunity->title,
                    'brand_name' => $opportunity->brand->pseudonyme,
                    'campaign_type' => $opportunity->campaign_type,
                    'payment_min' => $opportunity->budget_min,
                    'payment_max' => $opportunity->budget_max,
                    'deadline' => $opportunity->deadline->format('Y-m-d'),
                    'available_spots' => $opportunity->spots_remaining,
                ];
            });

        // Get parrain info if user has one
        $parrainInfo = null;
        if ($user->hasParrain()) {
            $parrainage = $user->parrainage;
            $parrainInfo = [
                'parrain_pseudonyme' => $parrainage->parrain->pseudonyme,
                'parrainee_at' => $parrainage->parrainee_at->format('Y-m-d'),
                'commission_rate' => $parrainage->commission_rate,
            ];
        }

        // Stats
        $stats = [
            'total_collaborations' => Collaboration::where('user_id', $user->id)->count(),
            'active_collaborations' => Collaboration::where('user_id', $user->id)
                ->where('status', 'in_progress')
                ->count(),
            'completed_collaborations' => Collaboration::where('user_id', $user->id)
                ->where('status', 'completed')
                ->count(),
            'total_applications' => $user->applications()->count(),
            'total_campaigns' => Opportunity::where('created_by', $user->id)->count(),
            'draft_campaigns' => Opportunity::where('created_by', $user->id)->where('status', 'draft')->count(),
            'active_campaigns' => Opportunity::where('created_by', $user->id)->where('status', 'active')->count(),
            'pending_campaigns' => Opportunity::where('created_by', $user->id)
                ->whereIn('approval_status', ['pending_parrain', 'pending_admin'])
                ->count(),
            'approved_campaigns' => Opportunity::where('created_by', $user->id)
                ->where('approval_status', 'approved')
                ->count(),
        ];

        $withdrawals = PaymentRequest::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($request) {
                return [
                    'id' => $request->id,
                    'amount_requested' => $request->amount_requested,
                    'status' => $request->status,
                    'recipient_phone' => $request->recipient_phone,
                    'method' => $request->method,
                    'created_at' => $request->created_at,
                    'reviewed_at' => $request->reviewed_at,
                ];
            });

        $payments = Payment::where('user_id', $user->id)
            ->where('type', 'withdrawal')
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($payment) {
                return [
                    'id' => $payment->id,
                    'amount' => $payment->amount,
                    'status' => $payment->status,
                    'method' => $payment->method,
                    'recipient_phone' => $payment->recipient_phone,
                    'transaction_id' => $payment->transaction_id,
                    'created_at' => $payment->created_at,
                ];
            });

        // Utiliser le dashboard simplifié qui fonctionne
        return Inertia::render('dashboard-simple', [
            'user_status' => $user->status,
            'balance' => [
                'available_balance' => $balance->available_balance,
                'pending_balance' => $balance->pending_balance,
                'total_earned' => $balance->total_earned,
                'can_withdraw' => $balance->can_withdraw,
            ],
            'stats' => $stats,
            'withdrawals' => $withdrawals,
            'payments' => $payments,
        ]);
    }
}
