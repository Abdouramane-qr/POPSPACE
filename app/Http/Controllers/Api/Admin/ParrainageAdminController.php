<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Services\ParrainageService;
use App\Models\User;
use App\Models\Parrainage;
use App\Models\Commission;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * ParrainageAdminController
 *
 * Admin management of the parrainage system.
 */
class ParrainageAdminController extends Controller
{
    protected ParrainageService $parrainageService;

    public function __construct(ParrainageService $parrainageService)
    {
        $this->parrainageService = $parrainageService;
    }

    /**
     * Promote a user to POP PARRAIN.
     * POST /api/admin/parrains
     */
    public function createParrain(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|uuid|exists:users,id',
        ]);

        try {
            $user = User::findOrFail($request->user_id);

            if ($user->isParrain()) {
                return response()->json(['error' => 'User is already a parrain'], 400);
            }

            // Create parrain role
            $user->roles()->create(['role' => 'parrain']);

            return response()->json([
                'message' => 'User promoted to POP PARRAIN successfully',
                'user' => $user->load('roles'),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * List all parrains.
     * GET /api/admin/parrains
     */
    public function listParrains(Request $request): JsonResponse
    {
        $query = User::whereHas('roles', function ($q) {
            $q->where('role', 'parrain');
        })->with(['profile', 'filleuls']);

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('pseudonyme', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $parrains = $query->paginate(20);

        return response()->json($parrains);
    }

    /**
     * Get stats for a specific parrain.
     * GET /api/admin/parrains/{id}/stats
     */
    public function parrainStats(string $parrainId): JsonResponse
    {
        try {
            $parrain = User::findOrFail($parrainId);

            if (!$parrain->isParrain()) {
                return response()->json(['error' => 'User is not a parrain'], 400);
            }

            $stats = $parrain->getParrainStats();
            return response()->json($stats);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }

    /**
     * Get all pending commissions.
     * GET /api/admin/commissions/pending
     */
    public function pendingCommissions(): JsonResponse
    {
        $commissions = Commission::pending()
            ->with(['parrainage.parrain', 'parrainage.filleul', 'payment'])
            ->latest('created_at')
            ->paginate(50);

        return response()->json($commissions);
    }

    /**
     * Pay commissions.
     * POST /api/admin/commissions/pay
     */
    public function payCommissions(Request $request): JsonResponse
    {
        $request->validate([
            'commission_ids' => 'required|array|min:1',
            'commission_ids.*' => 'required|uuid|exists:commissions,id',
        ]);

        try {
            $results = $this->parrainageService->payCommissions(
                $request->commission_ids,
                auth()->id()
            );

            return response()->json([
                'message' => 'Commissions processed',
                'results' => $results,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Get global parrainage system stats.
     * GET /api/admin/parrainages/stats
     */
    public function globalStats(): JsonResponse
    {
        $stats = [
            'total_parrains' => User::whereHas('roles', function ($q) {
                $q->where('role', 'parrain');
            })->count(),
            'total_parrainages' => Parrainage::count(),
            'active_parrainages' => Parrainage::active()->count(),
            'total_commissions' => [
                'count' => Commission::count(),
                'amount' => Commission::sum('commission_amount'),
                'pending' => Commission::pending()->sum('commission_amount'),
                'paid' => Commission::paid()->sum('commission_amount'),
            ],
            'this_month' => [
                'new_parrainages' => Parrainage::where('created_at', '>=', now()->startOfMonth())->count(),
                'commissions_generated' => Commission::where('created_at', '>=', now()->startOfMonth())->sum('commission_amount'),
            ],
        ];

        return response()->json($stats);
    }
}
