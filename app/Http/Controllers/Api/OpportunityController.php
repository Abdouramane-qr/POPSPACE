<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use App\Models\Application;
use App\Models\Notification;
use App\Models\ActivityLog;
use App\Services\OpportunityEligibilityService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class OpportunityController extends Controller
{
    protected OpportunityEligibilityService $eligibilityService;

    public function __construct(OpportunityEligibilityService $eligibilityService)
    {
        $this->eligibilityService = $eligibilityService;
    }

    /**
     * Build validator for opportunity creation/update payload.
     */
    protected function opportunityValidator(Request $request)
    {
        return Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'campaign_type' => 'required|string|in:story,post,video,event',
            'sector' => 'required|string|max:100',
            'budget_min' => 'required|integer|min:0',
            'budget_max' => 'required|integer|min:0|gte:budget_min',
            'currency' => 'nullable|string|max:10',
            'deadline' => 'required|date|after:tomorrow',
            'spots_total' => 'required|integer|min:1|max:50',
            'requirements' => 'nullable|array',
            'deliverables' => 'nullable|array',
            'target_audience' => 'nullable|array',
        ]);
    }

    /**
     * Get paginated list of opportunities with filters
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Opportunity::with(['brand.profile'])
                ->approved()
                ->where('status', 'active')
                ->where('deadline', '>', now())
                ->whereColumn('spots_filled', '<', 'spots_total');

            // Filter by sector
            if ($request->has('sector')) {
                $query->bySector($request->sector);
            }

            // Filter by campaign type
            if ($request->has('campaign_type')) {
                $query->byType($request->campaign_type);
            }

            // Filter by budget range
            if ($request->has('budget_min')) {
                $query->where('budget_min', '>=', $request->budget_min);
            }
            if ($request->has('budget_max')) {
                $query->where('budget_max', '<=', $request->budget_max);
            }

            // Filter by platforms (in requirements JSON)
            if ($request->has('platforms')) {
                $platforms = $request->platforms;
                if (is_string($platforms)) {
                    $platforms = explode(',', $platforms);
                }
                $query->whereJsonContains('requirements->platforms', $platforms);
            }

            // Filter by deadline
            if ($request->has('deadline')) {
                $query->where('deadline', '<=', $request->deadline);
            }

            // Filter only eligible opportunities for the current user
            if ($request->boolean('only_eligible') && Auth::check()) {
                $user = Auth::user();
                $allOpportunities = $query->get();
                $eligibleIds = [];

                foreach ($allOpportunities as $opportunity) {
                    if ($opportunity->isEligible($user)) {
                        $eligibleIds[] = $opportunity->id;
                    }
                }

                $query->whereIn('id', $eligibleIds);
            }

            // Sorting
            $sort = $request->get('sort', 'newest');
            switch ($sort) {
                case 'budget_desc':
                    $query->orderBy('budget_max', 'desc');
                    break;
                case 'deadline':
                    $query->orderBy('deadline', 'asc');
                    break;
                case 'newest':
                default:
                    $query->orderBy('created_at', 'desc');
                    break;
            }

            $opportunities = $query->paginate($request->get('per_page', 15));

            return response()->json($opportunities);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la récupération des opportunités',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get opportunity details with eligibility check
     */
    public function show(string $id): JsonResponse
    {
        try {
            $opportunity = Opportunity::with(['brand.profile', 'applications'])->findOrFail($id);

            // Autoriser la vue si approuvée ou propriétaire (créateur/brand) ou admin.
            $user = Auth::user();
            $isOwner = $user && in_array($user->id, [$opportunity->brand_id, $opportunity->created_by]);
            $isAdmin = $user && $user->isAdmin();

            if ($opportunity->approval_status !== 'approved' && ! $isOwner && ! $isAdmin) {
                return response()->json(['message' => 'Opportunité non accessible'], 404);
            }

            $response = [
                'opportunity' => $opportunity,
                'is_eligible' => false,
                'eligibility_details' => null,
                'has_applied' => false,
            ];

            if ($user) {
                $eligibility = $this->eligibilityService->getEligibilityDetails($opportunity, $user);
                $response['is_eligible'] = $eligibility['eligible'];
                $response['eligibility_details'] = $eligibility;

                // Check if user has already applied
                $response['has_applied'] = Application::where('opportunity_id', $id)
                    ->where('user_id', $user->id)
                    ->exists();
            }

            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Opportunité non trouvée',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Apply to an opportunity
     */
    public function apply(Request $request, string $id): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'pitch' => 'nullable|string|max:1000',
                'proposed_budget' => 'nullable|integer|min:0',
                'proposal_details' => 'nullable|array',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation échouée',
                    'errors' => $validator->errors()
                ], 422);
            }

            $opportunity = Opportunity::findOrFail($id);
            $user = Auth::user();

            // Check eligibility
            $eligibility = $this->eligibilityService->checkEligibility($opportunity, $user);
            if (!$eligibility['eligible']) {
                return response()->json([
                    'message' => 'Vous n\'êtes pas éligible pour cette opportunité',
                    'reasons' => $eligibility['reasons']
                ], 403);
            }

            // Create application
            $application = Application::create([
                'opportunity_id' => $opportunity->id,
                'user_id' => $user->id,
                'pitch' => $request->pitch,
                'proposed_budget' => $request->proposed_budget,
                'proposal_details' => $request->proposal_details,
                'status' => 'pending',
            ]);

            // Create notification for brand
            Notification::create([
                'user_id' => $opportunity->brand_id,
                'type' => 'new_application',
                'title' => 'Nouvelle candidature',
                'message' => sprintf(
                    '%s %s a candidaté pour votre campagne "%s"',
                    $user->profile->prenoms ?? '',
                    $user->profile->nom ?? '',
                    $opportunity->title
                ),
                'data' => [
                    'opportunity_id' => $opportunity->id,
                    'application_id' => $application->id,
                ],
            ]);

            return response()->json([
                'message' => 'Candidature soumise avec succès',
                'application' => $application->load(['opportunity', 'user.profile'])
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la candidature',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get current user's applications
     */
    public function myApplications(): JsonResponse
    {
        try {
            $user = Auth::user();

            $applications = Application::with(['opportunity.brand.profile'])
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'applications' => $applications
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la récupération des candidatures',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create a new opportunity (influenceur / marque)
     */
    public function store(Request $request): JsonResponse
    {
        $validator = $this->opportunityValidator($request);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation échouée',
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = $request->user();

        // workflow : si l'utilisateur a un parrain => pending_parrain, sinon pending_admin
        $approvalStatus = $user->hasParrain() ? 'pending_parrain' : 'pending_admin';

        $opportunity = Opportunity::create([
            'brand_id' => $user->id,
            'created_by' => $user->id,
            'title' => $request->title,
            'description' => $request->description,
            'campaign_type' => $request->campaign_type,
            'sector' => $request->sector,
            'budget_min' => $request->budget_min,
            'budget_max' => $request->budget_max,
            'currency' => $request->input('currency', 'FCFA'),
            'deadline' => $request->deadline,
            'spots_total' => $request->spots_total,
            'requirements' => $request->requirements,
            'deliverables' => $request->deliverables,
            'target_audience' => $request->target_audience,
            'status' => 'draft',
            'approval_status' => $approvalStatus,
        ]);

        // journal minimal
        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'campaign_created',
            'subject_type' => Opportunity::class,
            'subject_id' => $opportunity->id,
            'properties' => ['approval_status' => $approvalStatus],
        ]);

        return response()->json([
            'message' => 'Campagne créée et en attente de validation',
            'opportunity' => $opportunity,
        ], 201);
    }

    /**
     * Update a draft opportunity created by the current user.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $opportunity = Opportunity::findOrFail($id);
        $user = $request->user();

        if ($opportunity->created_by !== $user->id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        // Only allow edits while draft/pending (not yet approuvée/active)
        if ($opportunity->status !== 'draft' || $opportunity->approval_status === 'approved') {
            return response()->json([
                'message' => 'La campagne ne peut plus être modifiée une fois publiée.',
            ], 403);
        }

        $validator = $this->opportunityValidator($request);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation échouée',
                'errors' => $validator->errors(),
            ], 422);
        }

        $approvalStatus = $user->hasParrain() ? 'pending_parrain' : 'pending_admin';

        $opportunity->update([
            'title' => $request->title,
            'description' => $request->description,
            'campaign_type' => $request->campaign_type,
            'sector' => $request->sector,
            'budget_min' => $request->budget_min,
            'budget_max' => $request->budget_max,
            'currency' => $request->input('currency', 'FCFA'),
            'deadline' => $request->deadline,
            'spots_total' => $request->spots_total,
            'requirements' => $request->requirements,
            'deliverables' => $request->deliverables,
            'target_audience' => $request->target_audience,
            'status' => 'draft',
            'approval_status' => $approvalStatus,
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'campaign_updated',
            'subject_type' => Opportunity::class,
            'subject_id' => $opportunity->id,
            'properties' => ['approval_status' => $approvalStatus],
        ]);

        return response()->json([
            'message' => 'Campagne mise à jour',
            'opportunity' => $opportunity,
        ]);
    }

    /**
     * Delete a draft opportunity created by the current user.
     */
    public function destroy(Request $request, string $id): JsonResponse
    {
        $opportunity = Opportunity::findOrFail($id);
        $user = $request->user();

        if ($opportunity->created_by !== $user->id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        if ($opportunity->status !== 'draft') {
            return response()->json([
                'message' => 'Impossible de supprimer une campagne déjà publiée.',
            ], 403);
        }

        $opportunity->delete();

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'campaign_deleted',
            'subject_type' => Opportunity::class,
            'subject_id' => $id,
        ]);

        return response()->json([
            'message' => 'Campagne supprimée',
        ]);
    }

    /**
     * List campaigns created by current user.
     */
    public function myOpportunities(Request $request): JsonResponse
    {
        $user = $request->user();

        $opportunities = Opportunity::where('created_by', $user->id)
            ->latest()
            ->paginate($request->get('per_page', 15));

        return response()->json($opportunities);
    }
}
