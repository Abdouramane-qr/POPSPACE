<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use App\Models\Application;
use App\Models\Notification;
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
     * Get paginated list of opportunities with filters
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Opportunity::with(['brand.profile']);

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

            // Only show active and available opportunities
            $query->where('status', 'active')
                ->where('deadline', '>', now())
                ->whereColumn('spots_filled', '<', 'spots_total');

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
            $user = Auth::user();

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
}
