<?php

namespace App\Http\Controllers\Parrain;

use App\Http\Controllers\Controller;
use App\Services\ParrainageService;
use App\Models\PaymentRequest;
use App\Models\Payment;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __construct(
        private ParrainageService $parrainageService
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $rawStats = $this->parrainageService->getParrainDashboard($user->id);

        $stats = [
            'total_filleuls' => $rawStats['total_filleuls'] ?? 0,
            'active_filleuls' => $rawStats['filleuls_actifs'] ?? 0,
            'total_commissions_earned' => $rawStats['commissions']['total'] ?? 0,
            'pending_commissions' => $rawStats['commissions']['pending'] ?? 0,
            'paid_commissions' => $rawStats['commissions']['paid'] ?? 0,
            'this_month_commissions' => $rawStats['this_month']['commissions'] ?? 0,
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

        // Get master code
        $masterCode = $user->codesParrain()
            ->where('is_master_code', true)
            ->first();

        // Get recent filleuls (top 5)
        $filleuls = $user->filleuls()
            ->with(['filleul.profile', 'filleul.balance'])
            ->latest('parrainee_at')
            ->take(20)
            ->get()
            ->map(function ($parrainage) {
                return [
                    'id' => $parrainage->filleul->id,
                    'pseudonyme' => $parrainage->filleul->pseudonyme,
                    'email' => $parrainage->filleul->email,
                    'total_earned' => $parrainage->filleul->balance->total_earned ?? 0,
                    'commission_generated' => $parrainage->commissions()->sum('commission_amount'),
                    'parrainee_at' => $parrainage->parrainee_at,
                    'status' => $parrainage->filleul->status,
                ];
            });

        // Get recent commissions (top 5)
        $recentCommissions = $user->commissionsRecues()
            ->with(['parrainage.filleul'])
            ->latest('commissions.created_at')
            ->take(5)
            ->get()
            ->map(function ($commission) {
                return [
                    'id' => $commission->id,
                    'amount' => $commission->commission_amount,
                    'filleul' => $commission->parrainage->filleul->pseudonyme,
                    'status' => $commission->status,
                    'created_at' => $commission->created_at,
                    'paid_at' => $commission->paid_at,
                ];
            });

        // Get revenue chart data (last 30 days)
        $revenueChartData = $user->commissionsRecues()
            ->where('commissions.created_at', '>=', now()->subDays(30))
            ->selectRaw('DATE(commissions.created_at) as date, SUM(commissions.commission_amount) as total')
            ->groupBy('parrainages.parrain_id', 'date')
            ->orderBy('date')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->date,
                    'total' => $item->total,
                ];
            });

        return Inertia::render('parrain/dashboard-simple', [
            'user_status' => $user->status,
            'stats' => $stats,
            'masterCode' => $masterCode,
            'filleuls' => $filleuls,
            'withdrawals' => $withdrawals,
            'payments' => $payments,
        ]);
    }

    public function filleuls(Request $request)
    {
        $user = $request->user();
        $filleuls = $user->filleuls()
            ->with(['filleul.profile'])
            ->latest()
            ->paginate(20);

        return Inertia::render('parrain/filleuls', [
            'filleuls' => $filleuls,
        ]);
    }

    public function commissions(Request $request)
    {
        $user = $request->user();
        $commissions = $user->commissionsRecues()
            ->with(['parrainage.filleul'])
            ->latest('commissions.created_at')
            ->paginate(20);

        return Inertia::render('parrain/commissions', [
            'commissions' => $commissions,
        ]);
    }

    public function generateCode(Request $request)
    {
        $request->validate([
            'max_uses' => ['nullable', 'integer', 'min:1', 'max:100'],
            'expires_in_days' => ['nullable', 'integer', 'min:1', 'max:365'],
        ]);

        $code = $this->parrainageService->generateCodeForParrain(
            $request->user()->id,
            $request->input('max_uses', 1),
            $request->input('expires_in_days', 30)
        );

        return back()->with('success', "Code POPP généré : {$code->code}");
    }
}
