<?php

namespace App\Http\Controllers\Parrain;

use App\Http\Controllers\Controller;
use App\Services\ParrainageService;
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
        $stats = $this->parrainageService->getParrainDashboard($user->id);

        // Get master code
        $masterCode = $user->codesParrain()
            ->where('is_master_code', true)
            ->first();

        // Get recent filleuls (top 5)
        $filleuls = $user->filleuls()
            ->with(['filleul.profile', 'filleul.balance'])
            ->latest('parrainee_at')
            ->take(5)
            ->get()
            ->map(function ($parrainage) {
                return [
                    'id' => $parrainage->filleul->id,
                    'pseudonyme' => $parrainage->filleul->pseudonyme,
                    'email' => $parrainage->filleul->email,
                    'total_earned' => $parrainage->filleul->balance->total_earned ?? 0,
                    'commission_generated' => $parrainage->commissions()->sum('commission_amount'),
                    'parrainee_at' => $parrainage->parrainee_at,
                ];
            });

        // Get recent commissions (top 5)
        $recentCommissions = $user->commissionsRecues()
            ->with(['parrainage.filleul'])
            ->latest()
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
            ->where('created_at', '>=', now()->subDays(30))
            ->selectRaw('DATE(created_at) as date, SUM(commission_amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->date,
                    'total' => $item->total,
                ];
            });

        return Inertia::render('parrain/dashboard-simple', [
            'stats' => $stats,
            'masterCode' => $masterCode,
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
            ->latest()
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
