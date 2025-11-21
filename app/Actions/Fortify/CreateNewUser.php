<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Models\InvitationCode;
use App\Models\Parrainage;
use App\Events\FilleulRegistered;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user with POPSPACE registration flow.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        // Validation des champs obligatoires
        Validator::make($input, [
            // Étape 1: Code POPP
            'invitation_code' => ['required', 'string', 'exists:invitation_codes,code'],

            // Étape 2: Données personnelles
            'nom' => ['required', 'string', 'max:255'],
            'prenoms' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'telephone' => ['required', 'string', 'max:20'],
            'pays' => ['required', 'string', 'max:2'],
            'ville' => ['required', 'string', 'max:255'],
            'quartier' => ['nullable', 'string', 'max:255'],
            'annee_naissance' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') - 13)],
            'residence' => ['nullable', 'string'],
            'pseudonyme' => ['required', 'string', 'min:3', 'max:30', 'regex:/^[a-zA-Z0-9_-]+$/', Rule::unique(User::class)],
            'password' => $this->passwordRules(),

            // Étape 3: Données professionnelles
            'statut_professionnel' => ['nullable', 'string', 'max:255'],
            'domaine' => ['nullable', 'string', 'max:255'],

            // Étape 4: Réseaux sociaux (optionnel)
            'has_snapchat' => ['nullable', 'boolean'],
            'snapchat_username' => ['nullable', 'string', 'max:255'],
            'has_whatsapp' => ['nullable', 'boolean'],
            'whatsapp_number' => ['nullable', 'string', 'max:20'],
            'has_instagram' => ['nullable', 'boolean'],
            'instagram_username' => ['nullable', 'string', 'max:255'],
            'has_facebook' => ['nullable', 'boolean'],
            'facebook_username' => ['nullable', 'string', 'max:255'],

            // Étape 5: Paiement et consentement
            'numero_mobile_money' => ['required', 'string', 'max:20'],
            'accept_terms' => ['required', 'accepted'],
            'newsletter' => ['nullable', 'boolean'],
        ])->validate();

        // Vérifier que le code d'invitation est valide
        $invitationCode = InvitationCode::where('code', $input['invitation_code'])
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->first();

        if (!$invitationCode) {
            throw new \Exception('Code d\'invitation invalide ou expiré.');
        }

        if ($invitationCode->max_uses && $invitationCode->current_uses >= $invitationCode->max_uses) {
            throw new \Exception('Ce code d\'invitation a atteint son nombre maximum d\'utilisations.');
        }

        return DB::transaction(function () use ($input, $invitationCode) {
            // Créer l'utilisateur
            $user = User::create([
                'email' => $input['email'],
                'telephone' => $input['telephone'],
                'pseudonyme' => $input['pseudonyme'],
                'password' => Hash::make($input['password']),
                'status' => 'pending', // En attente de validation admin
            ]);

            // Créer le profil utilisateur
            $user->profile()->create([
                'nom' => $input['nom'],
                'prenoms' => $input['prenoms'],
                'annee_naissance' => $input['annee_naissance'],
                'pays' => $input['pays'],
                'ville' => $input['ville'],
                'quartier' => $input['quartier'] ?? null,
                'adresse_complete' => $input['residence'] ?? null,
                'profession' => $input['statut_professionnel'] ?? null,
                'domaine_specifique' => $input['domaine'] ?? null,
                'numero_paiement_mobile' => $input['numero_mobile_money'],
                'newsletter_consent' => $input['newsletter'] ?? false,
            ]);

            // Créer les comptes réseaux sociaux
            if (!empty($input['has_snapchat']) && !empty($input['snapchat_username'])) {
                $user->socialAccounts()->create([
                    'platform' => 'snapchat',
                    'platform_username' => $input['snapchat_username'],
                    'is_active' => true,
                ]);
            }

            if (!empty($input['has_whatsapp']) && !empty($input['whatsapp_number'])) {
                $user->socialAccounts()->create([
                    'platform' => 'whatsapp',
                    'platform_username' => $input['whatsapp_number'],
                    'is_active' => true,
                ]);
            }

            if (!empty($input['has_instagram']) && !empty($input['instagram_username'])) {
                $user->socialAccounts()->create([
                    'platform' => 'instagram',
                    'platform_username' => $input['instagram_username'],
                    'is_active' => true,
                ]);
            }

            if (!empty($input['has_facebook']) && !empty($input['facebook_username'])) {
                $user->socialAccounts()->create([
                    'platform' => 'facebook',
                    'platform_username' => $input['facebook_username'],
                    'is_active' => true,
                ]);
            }

            // Créer la relation de parrainage
            Parrainage::create([
                'parrain_id' => $invitationCode->parrain_id,
                'filleul_id' => $user->id,
                'code_used' => $input['invitation_code'],
                'status' => 'active',
            ]);

            // Incrémenter l'utilisation du code
            $invitationCode->increment('current_uses');

            // Créer le UserBalance
            $user->balance()->create([
                'user_id' => $user->id,
                'pending_balance' => 0,
                'available_balance' => 0,
                'total_earned' => 0,
                'total_withdrawn' => 0,
            ]);

            // Déclencher l'événement FilleulRegistered
            event(new FilleulRegistered($user, $invitationCode->parrain));

            return $user;
        });
    }
}
