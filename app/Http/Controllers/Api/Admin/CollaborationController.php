<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Collaboration;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class CollaborationController extends Controller
{
    /**
     * Get all collaborations
     */
    public function index(): JsonResponse
    {
        try {
            $collaborations = Collaboration::with(['opportunity', 'influencer.profile', 'brand.profile'])
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json(['collaborations' => $collaborations]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la récupération des collaborations',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get collaboration details
     */
    public function show(string $id): JsonResponse
    {
        try {
            $collaboration = Collaboration::with([
                'opportunity',
                'influencer.profile',
                'influencer.socialAccounts',
                'brand.profile',
                'application'
            ])->findOrFail($id);

            return response()->json([
                'collaboration' => $collaboration,
                'progress_percentage' => $collaboration->progress_percentage,
                'pending_deliverables' => $collaboration->pending_deliverables,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Collaboration non trouvée',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Validate a deliverable
     */
    public function validateDeliverable(Request $request, string $id): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'deliverable_id' => 'required|string',
                'action' => 'required|in:approve,reject',
                'notes' => 'nullable|string|max:500',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation échouée',
                    'errors' => $validator->errors()
                ], 422);
            }

            $collaboration = Collaboration::findOrFail($id);
            $deliverables = $collaboration->deliverables_status ?? [];
            $found = false;

            foreach ($deliverables as &$deliverable) {
                if ($deliverable['id'] === $request->deliverable_id) {
                    $deliverable['status'] = $request->action === 'approve' ? 'approved' : 'rejected';
                    $deliverable['validated_at'] = now()->toISOString();
                    if ($request->notes) {
                        $deliverable['validation_notes'] = $request->notes;
                    }
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                return response()->json([
                    'message' => 'Livrable non trouvé'
                ], 404);
            }

            $collaboration->deliverables_status = $deliverables;
            $collaboration->save();

            // Notification for influencer
            $status = $request->action === 'approve' ? 'approuvé' : 'rejeté';
            Notification::create([
                'user_id' => $collaboration->user_id,
                'type' => 'deliverable_' . $request->action . 'd',
                'title' => 'Livrable ' . $status,
                'message' => sprintf(
                    'Un livrable a été %s pour la collaboration "%s"',
                    $status,
                    $collaboration->opportunity->title ?? ''
                ),
                'data' => [
                    'collaboration_id' => $collaboration->id,
                    'deliverable_id' => $request->deliverable_id,
                ],
            ]);

            return response()->json([
                'message' => 'Livrable validé',
                'collaboration' => $collaboration->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la validation',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
