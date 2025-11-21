<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return response()->json([
            'profile' => $request->user()->profile
        ]);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'sometimes|string',
            'prenoms' => 'sometimes|string',
            'annee_naissance' => 'sometimes|integer',
            'pays' => 'sometimes|in:BF,CI,ML,SN,NE,TG,BJ',
            'ville' => 'nullable|string',
            'quartier' => 'nullable|string',
            'adresse_complete' => 'nullable|string',
            'profession' => 'nullable|in:eleve,entrepreneur,fonctionnaire',
            'domaine_specifique' => 'nullable|string',
            'numero_paiement_mobile' => 'nullable|string',
            'newsletter_consent' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $request->user()->profile->update($request->all());

        return response()->json([
            'profile' => $request->user()->profile,
            'message' => 'Profil mis à jour avec succès'
        ]);
    }

    public function uploadAvatar(Request $request)
    {
        // Avatar upload logic will be implemented later
        return response()->json([
            'message' => 'Upload avatar - à implémenter'
        ]);
    }

    public function stats(Request $request)
    {
        $user = $request->user();
        $profile = $user->profile;

        // Calculate total followers from social accounts
        $totalFollowers = $user->socialAccounts()->sum('followers_count');

        // Calculate engagement score (average of all social accounts)
        $socialAccounts = $user->socialAccounts;
        $engagementScore = 0;
        if ($socialAccounts->count() > 0) {
            $totalEngagement = 0;
            foreach ($socialAccounts as $account) {
                // Simple engagement calculation: (followers + views) / 2
                $followers = $account->followers_count ?? 0;
                $views = $account->average_views ?? 0;
                $totalEngagement += ($followers + $views) / 2;
            }
            $engagementScore = $totalEngagement / $socialAccounts->count();
        }

        $stats = [
            'member_since' => $user->created_at->format('Y-m-d H:i:s'),
            'days_as_member' => $user->created_at->diffInDays(now()),
            'total_followers' => $totalFollowers,
            'engagement_score' => round($engagementScore, 2),
            'influence_verified' => $user->status === 'active',
            'social_accounts_count' => $socialAccounts->count(),
            'active_social_accounts' => $socialAccounts->where('is_active', true)->count(),
            'profile_completion' => $this->calculateProfileCompletion($user, $profile),

            // Mock campaign stats (will be replaced when campaigns table exists)
            'campaigns_participated' => 0,
            'campaigns_completed' => 0,
            'success_rate' => 0,
            'total_earnings' => 0,
            'average_earnings' => 0,
        ];

        return response()->json($stats);
    }

    /**
     * Calculate profile completion percentage
     */
    private function calculateProfileCompletion($user, $profile)
    {
        $fields = [
            'nom' => $profile->nom,
            'prenoms' => $profile->prenoms,
            'annee_naissance' => $profile->annee_naissance,
            'pays' => $profile->pays,
            'ville' => $profile->ville,
            'quartier' => $profile->quartier,
            'profession' => $profile->profession,
            'numero_paiement_mobile' => $profile->numero_paiement_mobile,
            'avatar_url' => $profile->avatar_url,
            'pseudonyme' => $user->pseudonyme,
        ];

        $filledFields = 0;
        $totalFields = count($fields);

        foreach ($fields as $value) {
            if (!empty($value)) {
                $filledFields++;
            }
        }

        return round(($filledFields / $totalFields) * 100);
    }
}
