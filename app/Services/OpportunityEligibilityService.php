<?php

namespace App\Services;

use App\Models\Opportunity;
use App\Models\User;

/**
 * OpportunityEligibilityService
 *
 * Service to check if an influencer is eligible for an opportunity.
 */
class OpportunityEligibilityService
{
    /**
     * Check if a user is eligible for an opportunity
     *
     * @param Opportunity $opportunity
     * @param User $user
     * @return array ['eligible' => bool, 'reasons' => array]
     */
    public function checkEligibility(Opportunity $opportunity, User $user): array
    {
        $reasons = [];
        $eligible = true;

        // Check if user has a profile
        if (!$user->profile) {
            $eligible = false;
            $reasons[] = 'Profil incomplet. Veuillez compléter votre profil.';
            return ['eligible' => $eligible, 'reasons' => $reasons];
        }

        $requirements = $opportunity->requirements ?? [];

        // Check minimum followers requirement
        if (isset($requirements['min_followers'])) {
            $minFollowers = (int) $requirements['min_followers'];
            $userFollowers = $user->profile->total_followers ?? 0;

            if ($userFollowers < $minFollowers) {
                $eligible = false;
                $reasons[] = sprintf(
                    'Nombre minimum de followers requis: %s (vous avez: %s)',
                    number_format($minFollowers),
                    number_format($userFollowers)
                );
            }
        }

        // Check engagement score requirement
        if (isset($requirements['engagement_min'])) {
            $minEngagement = (float) $requirements['engagement_min'];
            $userEngagement = $user->profile->engagement_score ?? 0;

            if ($userEngagement < $minEngagement) {
                $eligible = false;
                $reasons[] = sprintf(
                    'Score d\'engagement minimum requis: %.2f%% (vous avez: %.2f%%)',
                    $minEngagement,
                    $userEngagement
                );
            }
        }

        // Check required platforms
        if (isset($requirements['platforms']) && !empty($requirements['platforms'])) {
            $requiredPlatforms = $requirements['platforms'];
            $userSocialAccounts = $user->socialAccounts;
            $userPlatforms = $userSocialAccounts->pluck('platform')->toArray();

            $missingPlatforms = [];
            foreach ($requiredPlatforms as $platform) {
                if (!in_array($platform, $userPlatforms)) {
                    $missingPlatforms[] = ucfirst($platform);
                }
            }

            if (!empty($missingPlatforms)) {
                $eligible = false;
                $reasons[] = sprintf(
                    'Plateformes manquantes: %s',
                    implode(', ', $missingPlatforms)
                );
            }
        }

        // Check if opportunity has available spots
        if (!$opportunity->hasAvailableSpots()) {
            $eligible = false;
            $reasons[] = 'Cette opportunité est complète (toutes les places sont prises).';
        }

        // Check if opportunity has expired
        if ($opportunity->is_expired) {
            $eligible = false;
            $reasons[] = 'Cette opportunité a expiré.';
        }

        // Check if opportunity is active
        if ($opportunity->status !== 'active') {
            $eligible = false;
            $reasons[] = 'Cette opportunité n\'est plus active.';
        }

        // Check if user has already applied
        $alreadyApplied = $opportunity->applications()
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyApplied) {
            $eligible = false;
            $reasons[] = 'Vous avez déjà candidaté à cette opportunité.';
        }

        return [
            'eligible' => $eligible,
            'reasons' => $reasons,
        ];
    }

    /**
     * Get eligibility details for display
     *
     * @param Opportunity $opportunity
     * @param User $user
     * @return array
     */
    public function getEligibilityDetails(Opportunity $opportunity, User $user): array
    {
        $result = $this->checkEligibility($opportunity, $user);
        $requirements = $opportunity->requirements ?? [];

        return [
            'eligible' => $result['eligible'],
            'reasons' => $result['reasons'],
            'requirements' => [
                'min_followers' => $requirements['min_followers'] ?? null,
                'engagement_min' => $requirements['engagement_min'] ?? null,
                'platforms' => $requirements['platforms'] ?? [],
            ],
            'user_stats' => [
                'total_followers' => $user->profile->total_followers ?? 0,
                'engagement_score' => $user->profile->engagement_score ?? 0,
                'platforms' => $user->socialAccounts->pluck('platform')->toArray(),
            ],
        ];
    }
}
