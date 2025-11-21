<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Collaboration;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class CollaborationController extends Controller
{
    /**
     * Get current user's collaborations grouped by status
     */
    public function index(): JsonResponse
    {
        try {
            $user = Auth::user();

            $collaborations = Collaboration::with(['opportunity', 'brand.profile'])
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();

            $grouped = [
                'in_progress' => $collaborations->where('status', 'in_progress')->values(),
                'completed' => $collaborations->where('status', 'completed')->values(),
                'cancelled' => $collaborations->where('status', 'cancelled')->values(),
            ];

            return response()->json($grouped);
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
            $user = Auth::user();
            $collaboration = Collaboration::with(['opportunity', 'brand.profile', 'application'])
                ->findOrFail($id);

            // Check authorization
            if ($collaboration->user_id !== $user->id) {
                return response()->json([
                    'message' => 'Non autorisé'
                ], 403);
            }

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
     * Submit a deliverable
     */
    public function submitDeliverable(Request $request, string $id): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'deliverable_id' => 'required|string',
                'proof_file' => 'required|file|mimes:jpg,jpeg,png,pdf,mp4,mov|max:20480', // 20MB max
                'notes' => 'nullable|string|max:500',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation échouée',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = Auth::user();
            $collaboration = Collaboration::findOrFail($id);

            // Check authorization
            if ($collaboration->user_id !== $user->id) {
                return response()->json([
                    'message' => 'Non autorisé'
                ], 403);
            }

            // Check if collaboration is in progress
            if (!$collaboration->isInProgress()) {
                return response()->json([
                    'message' => 'Cette collaboration n\'est plus en cours'
                ], 400);
            }

            // Upload file
            $file = $request->file('proof_file');
            $path = $file->store('deliverables', 'public');
            $url = Storage::url($path);

            // Submit deliverable
            $success = $collaboration->submitDeliverable(
                $request->deliverable_id,
                $url,
                $request->notes
            );

            if (!$success) {
                return response()->json([
                    'message' => 'Livrable non trouvé'
                ], 404);
            }

            // Create notification for brand if all deliverables submitted
            if ($collaboration->allDeliverablesSubmitted()) {
                Notification::create([
                    'user_id' => $collaboration->brand_id,
                    'type' => 'all_deliverables_submitted',
                    'title' => 'Tous les livrables soumis',
                    'message' => sprintf(
                        '%s %s a soumis tous les livrables pour "%s"',
                        $user->profile->prenoms ?? '',
                        $user->profile->nom ?? '',
                        $collaboration->opportunity->title ?? ''
                    ),
                    'data' => [
                        'collaboration_id' => $collaboration->id,
                    ],
                ]);
            }

            return response()->json([
                'message' => 'Livrable soumis avec succès',
                'collaboration' => $collaboration->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la soumission du livrable',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark collaboration as complete
     */
    public function complete(string $id): JsonResponse
    {
        try {
            $user = Auth::user();
            $collaboration = Collaboration::findOrFail($id);

            // Check authorization
            if ($collaboration->user_id !== $user->id) {
                return response()->json([
                    'message' => 'Non autorisé'
                ], 403);
            }

            // Complete the collaboration
            $success = $collaboration->complete();

            if (!$success) {
                return response()->json([
                    'message' => 'Impossible de terminer: tous les livrables doivent être soumis'
                ], 400);
            }

            // Notification for brand
            Notification::create([
                'user_id' => $collaboration->brand_id,
                'type' => 'collaboration_completed',
                'title' => 'Collaboration terminée',
                'message' => sprintf(
                    'La collaboration "%s" avec %s %s est terminée',
                    $collaboration->opportunity->title ?? '',
                    $user->profile->prenoms ?? '',
                    $user->profile->nom ?? ''
                ),
                'data' => [
                    'collaboration_id' => $collaboration->id,
                ],
            ]);

            return response()->json([
                'message' => 'Collaboration terminée avec succès',
                'collaboration' => $collaboration->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la finalisation',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Rate the brand
     */
    public function rate(Request $request, string $id): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'rating' => 'required|integer|min:1|max:5',
                'review' => 'nullable|string|max:1000',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation échouée',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = Auth::user();
            $collaboration = Collaboration::findOrFail($id);

            // Check authorization
            if ($collaboration->user_id !== $user->id) {
                return response()->json([
                    'message' => 'Non autorisé'
                ], 403);
            }

            // Rate the brand
            $success = $collaboration->rateByInfluencer(
                $request->rating,
                $request->review
            );

            if (!$success) {
                return response()->json([
                    'message' => 'Erreur lors de la notation'
                ], 400);
            }

            return response()->json([
                'message' => 'Notation enregistrée avec succès',
                'collaboration' => $collaboration->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la notation',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
