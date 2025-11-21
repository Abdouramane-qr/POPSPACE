<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use App\Models\Application;
use App\Models\Collaboration;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OpportunityController extends Controller
{
    /**
     * Get all opportunities with stats
     */
    public function index(): JsonResponse
    {
        try {
            $opportunities = Opportunity::with(['brand.profile', 'applications', 'collaborations'])
                ->withCount(['applications', 'collaborations'])
                ->orderBy('created_at', 'desc')
                ->get();

            $stats = [
                'total' => $opportunities->count(),
                'active' => $opportunities->where('status', 'active')->count(),
                'completed' => $opportunities->where('status', 'completed')->count(),
                'pending_applications' => Application::where('status', 'pending')->count(),
            ];

            return response()->json([
                'opportunities' => $opportunities,
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la récupération des opportunités',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get opportunity details
     */
    public function show(string $id): JsonResponse
    {
        try {
            $opportunity = Opportunity::with(['brand.profile', 'applications.user.profile', 'collaborations'])
                ->findOrFail($id);

            return response()->json(['opportunity' => $opportunity]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Opportunité non trouvée',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Create a new opportunity
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'brand_id' => 'required|uuid|exists:users,id',
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'campaign_type' => 'required|in:story,post,video,event',
                'sector' => 'required|string',
                'budget_min' => 'required|integer|min:0',
                'budget_max' => 'required|integer|min:0|gte:budget_min',
                'deadline' => 'required|date|after:now',
                'spots_total' => 'required|integer|min:1',
                'requirements' => 'nullable|array',
                'deliverables' => 'required|array|min:1',
                'target_audience' => 'nullable|array',
                'is_featured' => 'nullable|boolean',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation échouée',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Generate IDs for deliverables
            $deliverables = $request->deliverables;
            foreach ($deliverables as &$deliverable) {
                $deliverable['id'] = Str::uuid()->toString();
                $deliverable['status'] = 'pending';
            }

            $opportunity = Opportunity::create([
                'brand_id' => $request->brand_id,
                'title' => $request->title,
                'description' => $request->description,
                'campaign_type' => $request->campaign_type,
                'sector' => $request->sector,
                'budget_min' => $request->budget_min,
                'budget_max' => $request->budget_max,
                'deadline' => $request->deadline,
                'spots_total' => $request->spots_total,
                'requirements' => $request->requirements,
                'deliverables' => $deliverables,
                'target_audience' => $request->target_audience,
                'status' => 'active',
                'is_featured' => $request->boolean('is_featured', false),
                'published_at' => now(),
            ]);

            return response()->json([
                'message' => 'Opportunité créée avec succès',
                'opportunity' => $opportunity
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la création',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update an opportunity
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $opportunity = Opportunity::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'title' => 'sometimes|string|max:255',
                'description' => 'sometimes|string',
                'campaign_type' => 'sometimes|in:story,post,video,event',
                'sector' => 'sometimes|string',
                'budget_min' => 'sometimes|integer|min:0',
                'budget_max' => 'sometimes|integer|min:0',
                'deadline' => 'sometimes|date',
                'spots_total' => 'sometimes|integer|min:1',
                'status' => 'sometimes|in:draft,active,paused,completed,cancelled',
                'requirements' => 'nullable|array',
                'deliverables' => 'sometimes|array|min:1',
                'target_audience' => 'nullable|array',
                'is_featured' => 'nullable|boolean',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation échouée',
                    'errors' => $validator->errors()
                ], 422);
            }

            $opportunity->update($request->only([
                'title', 'description', 'campaign_type', 'sector',
                'budget_min', 'budget_max', 'deadline', 'spots_total',
                'status', 'requirements', 'deliverables', 'target_audience', 'is_featured'
            ]));

            return response()->json([
                'message' => 'Opportunité mise à jour',
                'opportunity' => $opportunity->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la mise à jour',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete an opportunity
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $opportunity = Opportunity::findOrFail($id);
            $opportunity->delete();

            return response()->json([
                'message' => 'Opportunité supprimée avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la suppression',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * List applications for an opportunity
     */
    public function listApplications(string $opportunityId): JsonResponse
    {
        try {
            $applications = Application::with(['user.profile', 'user.socialAccounts'])
                ->where('opportunity_id', $opportunityId)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json(['applications' => $applications]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la récupération des candidatures',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Review an application (accept or reject)
     */
    public function reviewApplication(Request $request, string $applicationId): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'action' => 'required|in:accept,reject',
                'notes' => 'nullable|string|max:1000',
                'rejection_reason' => 'required_if:action,reject|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation échouée',
                    'errors' => $validator->errors()
                ], 422);
            }

            $application = Application::with(['opportunity', 'user.profile'])->findOrFail($applicationId);
            $admin = Auth::user();

            DB::beginTransaction();

            if ($request->action === 'accept') {
                // Accept application
                $application->accept($admin->id, $request->notes);

                // Create collaboration
                $opportunity = $application->opportunity;
                $deliverables = $opportunity->deliverables ?? [];

                $collaboration = Collaboration::create([
                    'application_id' => $application->id,
                    'opportunity_id' => $opportunity->id,
                    'user_id' => $application->user_id,
                    'brand_id' => $opportunity->brand_id,
                    'agreed_budget' => $application->proposed_budget ?? $opportunity->budget_max,
                    'deliverables_status' => $deliverables,
                    'status' => 'in_progress',
                    'payment_status' => 'pending',
                    'started_at' => now(),
                ]);

                // Increment spots_filled
                $opportunity->incrementSpotsFilled();

                // Notification for influencer
                Notification::create([
                    'user_id' => $application->user_id,
                    'type' => 'application_accepted',
                    'title' => 'Candidature acceptée',
                    'message' => sprintf(
                        'Votre candidature pour "%s" a été acceptée !',
                        $opportunity->title
                    ),
                    'data' => [
                        'collaboration_id' => $collaboration->id,
                        'opportunity_id' => $opportunity->id,
                    ],
                ]);

                DB::commit();

                return response()->json([
                    'message' => 'Candidature acceptée et collaboration créée',
                    'application' => $application->fresh(),
                    'collaboration' => $collaboration
                ]);
            } else {
                // Reject application
                $application->reject($admin->id, $request->rejection_reason);

                // Notification for influencer
                Notification::create([
                    'user_id' => $application->user_id,
                    'type' => 'application_rejected',
                    'title' => 'Candidature refusée',
                    'message' => sprintf(
                        'Votre candidature pour "%s" a été refusée.',
                        $application->opportunity->title
                    ),
                    'data' => [
                        'opportunity_id' => $application->opportunity_id,
                        'reason' => $request->rejection_reason,
                    ],
                ]);

                DB::commit();

                return response()->json([
                    'message' => 'Candidature refusée',
                    'application' => $application->fresh()
                ]);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Erreur lors de la révision',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
