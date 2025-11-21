<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ParrainageService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * ParrainController
 *
 * Handles all parrain (POP PARRAIN) related endpoints.
 */
class ParrainController extends Controller
{
    protected ParrainageService $parrainageService;

    public function __construct(ParrainageService $parrainageService)
    {
        $this->parrainageService = $parrainageService;
    }

    /**
     * Get parrain dashboard with stats.
     * GET /api/parrain/dashboard
     */
    public function dashboard(): JsonResponse
    {
        try {
            $dashboard = $this->parrainageService->getParrainDashboard(auth()->id());
            return response()->json($dashboard);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Get list of filleuls.
     * GET /api/parrain/filleuls
     */
    public function mesFilleuls(): JsonResponse
    {
        $filleuls = auth()->user()->filleuls()
            ->with(['filleul.profile', 'filleul.socialAccounts'])
            ->latest('created_at')
            ->get();

        return response()->json($filleuls);
    }

    /**
     * Get details of a specific filleul.
     * GET /api/parrain/filleuls/{id}
     */
    public function filleulDetails(string $filleulId): JsonResponse
    {
        try {
            $details = $this->parrainageService->getFilleulDetails(auth()->id(), $filleulId);
            return response()->json($details);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }

    /**
     * Get list of commissions.
     * GET /api/parrain/commissions
     */
    public function mesCommissions(Request $request): JsonResponse
    {
        $query = auth()->user()->commissionsRecues()
            ->with(['parrainage.filleul.profile', 'payment']);

        // Filters
        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->filleul_id) {
            $query->whereHas('parrainage', function ($q) use ($request) {
                $q->where('filleul_id', $request->filleul_id);
            });
        }

        $commissions = $query->latest('created_at')->paginate(20);

        return response()->json($commissions);
    }

    /**
     * Generate a new invitation code.
     * POST /api/parrain/codes
     */
    public function genererCode(Request $request): JsonResponse
    {
        $request->validate([
            'max_uses' => 'nullable|integer|min:1|max:100',
            'expires_in_days' => 'nullable|integer|min:1|max:365',
        ]);

        try {
            $code = $this->parrainageService->generateCodeForParrain(
                auth()->id(),
                $request->input('max_uses', 1),
                $request->input('expires_in_days', 30)
            );

            return response()->json([
                'message' => 'Code generated successfully',
                'code' => $code,
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Get list of generated codes.
     * GET /api/parrain/codes
     */
    public function mesCodes(): JsonResponse
    {
        $codes = auth()->user()->codesParrain()
            ->latest('created_at')
            ->get();

        return response()->json($codes);
    }

    /**
     * Get parrain stats.
     * GET /api/parrain/stats
     */
    public function stats(): JsonResponse
    {
        $stats = auth()->user()->getParrainStats();
        return response()->json($stats);
    }
}
