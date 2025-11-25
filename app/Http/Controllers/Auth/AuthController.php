<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\UserRole;
use App\Models\InvitationCode;
use App\Services\ParrainageService;
use App\Events\FilleulRegistered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;

class AuthController extends Controller
{
    public function __construct(
        private ParrainageService $parrainageService
    ) {}

    public function showLogin()
    {
        return Inertia::render('auth/login');
    }

    public function login(Request $request)
    {
        // Map alternate field names that might come from mobile/app clients
        $inputTelephone = $request->input('telephone')
            ?? $request->input('phone')
            ?? $request->input('mobile')
            ?? $request->input('phone_number')
            ?? $request->input('login'); // some clients send "login" for phone/email
        $inputEmail = $request->input('email')
            ?? $request->input('identifier')
            ?? (filter_var($request->input('login'), FILTER_VALIDATE_EMAIL) ? $request->input('login') : null);

        $request->merge([
            'telephone' => $inputTelephone,
            'email' => $inputEmail,
        ]);

        // Fallback: if telephone still empty but country code + local number are provided, build it.
        if (!$request->filled('telephone')) {
            $countryCode = $request->input('countryCode')
                ?? $request->input('country_code')
                ?? $request->input('dial_code');
            $localNumber = $request->input('localNumber')
                ?? $request->input('local_number')
                ?? $request->input('phone_local');

            if ($countryCode && $localNumber) {
                $digits = preg_replace('/\D+/', '', (string) $localNumber);
                $dial = preg_replace('/\D+/', '', (string) $countryCode);

                if ($digits && $dial) {
                    $request->merge([
                        'telephone' => '+' . $dial . $digits,
                    ]);
                }
            }
        }

        $validated = $request->validate([
            'email' => ['nullable', 'email'],
            'telephone' => ['nullable', 'string', 'regex:/^\\+?[0-9\\s]{7,20}$/'],
            'password' => ['required'],
        ], [
            'telephone.required' => 'Le numéro de téléphone est requis pour la connexion.',
            'telephone.regex' => 'Format de téléphone invalide.',
        ]);
        $validated = array_merge(['email' => null, 'telephone' => null], $validated);

        if (!$validated['email'] && !$validated['telephone']) {
            return back()->withErrors(['telephone' => 'Utilisez votre téléphone (ou email si vous êtes admin).']);
        }

        $normalizedTelephone = $validated['telephone']
            ? preg_replace('/\s+/', '', $validated['telephone'])
            : null;
        $digitsTelephone = $validated['telephone']
            ? preg_replace('/\D+/', '', $validated['telephone'])
            : null;
        $identifier = $digitsTelephone
            ?? ($normalizedTelephone ?? null)
            ?? ($validated['email'] ? strtolower($validated['email']) : null);
        $throttleKey = md5('login'.implode('|', [$identifier, $request->ip()]));

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            return response()->json(['message' => 'Trop de tentatives, réessayez plus tard.'], 429);
        }

        RateLimiter::hit($throttleKey);

        $remember = $request->boolean('remember');
        $attempted = false;
        $user = null;

        // Admin ou parrain: connexion par email
        if ($validated['email']) {
            $user = User::where('email', $validated['email'])->first();

            if ($user && ($user->isAdmin() || $user->isParrain())) {
                $attempted = Auth::attempt([
                    'email' => $validated['email'],
                    'password' => $validated['password'],
                ], $remember);
            }
        }

        // Autres profils: connexion par téléphone
        if (!$attempted && $validated['telephone']) {
            $user = User::where('telephone', $validated['telephone'])
                ->orWhere('telephone', $normalizedTelephone)
                ->orWhere('telephone', $digitsTelephone)
                ->first();

            $phoneCandidates = array_values(array_unique(array_filter([
                $validated['telephone'],
                $normalizedTelephone,
                $digitsTelephone,
                $digitsTelephone ? '+' . $digitsTelephone : null,
            ])));

            foreach ($phoneCandidates as $phone) {
                if ($attempted) {
                    break;
                }

                $attempted = Auth::attempt([
                    'telephone' => $phone,
                    'password' => $validated['password'],
                ], $remember);
            }

            if (!$attempted && $user && Hash::check($validated['password'], $user->password)) {
                Auth::login($user, $remember);
                $attempted = true;
            }
        }

        if ($user && $user->hasEnabledTwoFactorAuthentication() && Hash::check($validated['password'], $user->password)) {
            Auth::logout();
            $request->session()->put('login.id', $user->id);

            return redirect()->route('two-factor.login');
        }

        if ($attempted) {
            $request->session()->regenerate();
            $user = Auth::user();

            return redirect()->intended($user->dashboardRoute());
        }

        return back()->withErrors(['telephone' => 'Identifiants invalides ou type de connexion incorrect.'])->onlyInput('telephone');
    }

    public function showRegister()
    {
        return Inertia::render('auth/register-popspace');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            // Étape 1: Code POPP
            'invitation_code' => ['required', 'string'],

            // Étape 2: Données personnelles
            'nom' => ['required', 'string', 'max:100'],
            'prenoms' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'telephone' => ['required', 'string', 'max:20', 'regex:/^\\+?[0-9\\s]{7,20}$/', Rule::unique('users', 'telephone')],
            'pays' => ['required', 'string', 'in:BF,CI,ML,SN,NE,TG,BJ'],
            'ville' => ['required', 'string', 'max:100'],
            'quartier' => ['nullable', 'string', 'max:100'],
            'annee_naissance' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') - 13)],
            'residence' => ['nullable', 'string'],
            'pseudonyme' => ['required', 'string', 'min:3', 'max:30', 'unique:users', 'regex:/^[a-zA-Z0-9_-]+$/'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],

            // Étape 3: Données professionnelles
            'statut_professionnel' => ['required', 'string', 'max:255'],
            'domaine' => ['required', 'string', 'max:255'],

            // Étape 4: Réseaux sociaux (optionnel)
            'has_snapchat' => ['nullable', 'boolean'],
            'snapchat_username' => ['nullable', 'string', 'max:255'],
            'snapchat_screenshot' => ['nullable', 'file', 'image', 'max:10240'],
            'has_whatsapp' => ['nullable', 'boolean'],
            'whatsapp_number' => ['nullable', 'string', 'max:20'],
            'whatsapp_screenshot' => ['nullable', 'file', 'image', 'max:10240'],
            'has_instagram' => ['nullable', 'boolean'],
            'instagram_username' => ['nullable', 'string', 'max:255'],
            'instagram_screenshot' => ['nullable', 'file', 'image', 'max:10240'],
            'has_facebook' => ['nullable', 'boolean'],
            'facebook_username' => ['nullable', 'string', 'max:255'],
            'facebook_screenshot' => ['nullable', 'file', 'image', 'max:10240'],

            // Étape 5: Paiement et consentement
            'numero_mobile_money' => ['required', 'string', 'max:20'],
            'accept_terms' => ['required', 'accepted'],
            'newsletter' => ['nullable', 'boolean'],
        ]);

        $invitationCode = InvitationCode::where('code', $validated['invitation_code'])
            ->whereNotNull('parrain_id')
            ->where(fn($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->whereNotIn('status', ['revoked', 'expired'])
            ->first();

        if (!$invitationCode || !$invitationCode->isValid()) {
            return back()->withErrors(['invitation_code' => 'Code invalide, expiré ou limite atteinte.']);
        }

        $user = User::create([
            'email' => $validated['email'],
            'telephone' => $validated['telephone'],
            'pseudonyme' => $validated['pseudonyme'],
            'password' => Hash::make($validated['password']),
            'status' => 'pending',
            'email_verified' => false,
            'profile_completed' => true,
            'invitation_code' => $validated['invitation_code'],
        ]);

        UserProfile::create([
            'user_id' => $user->id,
            'nom' => $validated['nom'],
            'prenoms' => $validated['prenoms'],
            'annee_naissance' => $validated['annee_naissance'],
            'pays' => $validated['pays'],
            'ville' => $validated['ville'],
            'quartier' => $validated['quartier'] ?? null,
            'adresse_complete' => $validated['residence'] ?? null,
            'profession' => $validated['statut_professionnel'],
            'domaine_specifique' => $validated['domaine'],
            'numero_paiement_mobile' => $validated['numero_mobile_money'],
            'newsletter_consent' => $validated['newsletter'] ?? false,
        ]);

        // Créer les comptes réseaux sociaux
        if (!empty($validated['has_snapchat']) && !empty($validated['snapchat_username'])) {
            $user->socialAccounts()->create([
                'platform' => 'snapchat',
                'platform_username' => $validated['snapchat_username'],
                'is_active' => true,
            ]);
        }

        if (!empty($validated['has_whatsapp']) && !empty($validated['whatsapp_number'])) {
            $user->socialAccounts()->create([
                'platform' => 'whatsapp',
                'platform_username' => $validated['whatsapp_number'],
                'is_active' => true,
            ]);
        }

        if (!empty($validated['has_instagram']) && !empty($validated['instagram_username'])) {
            $user->socialAccounts()->create([
                'platform' => 'instagram',
                'platform_username' => $validated['instagram_username'],
                'is_active' => true,
            ]);
        }

        if (!empty($validated['has_facebook']) && !empty($validated['facebook_username'])) {
            $user->socialAccounts()->create([
                'platform' => 'facebook',
                'platform_username' => $validated['facebook_username'],
                'is_active' => true,
            ]);
        }

        UserRole::create(['user_id' => $user->id, 'role' => 'user']);

        $parrainage = $this->parrainageService->createParrainage($user->id, $invitationCode->id);

        // Incrémenter les utilisations
        $invitationCode->increment('current_uses');

        // Pour les codes non-master, marquer comme 'used' si max atteint
        if (!$invitationCode->is_master_code && $invitationCode->max_uses && $invitationCode->current_uses >= $invitationCode->max_uses) {
            $invitationCode->update(['status' => 'used']);
        }

        // Créer le UserBalance
        $user->balance()->create([
            'user_id' => $user->id,
            'pending_balance' => 0,
            'available_balance' => 0,
            'total_earned' => 0,
            'total_withdrawn' => 0,
        ]);

        event(new FilleulRegistered($parrainage));

        Auth::login($user);

        // Recharger l'utilisateur avec ses rôles pour la vérification
        $user->refresh();
        $user->load('roles');

        // Role-based redirect after registration
        $successMessage = 'Inscription réussie ! Bienvenue sur POPSPACE.';
        if (!$user->isAdmin()) {
            $successMessage .= ' Votre compte est en attente de validation par notre équipe.';
        }

        return redirect($user->dashboardRoute())->with('success', $successMessage);
    }

    public function verifyInvitationCode(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string'],
        ]);

        $invitationCode = InvitationCode::where('code', $validated['code'])
            ->whereNotNull('parrain_id')
            ->whereNotIn('status', ['revoked', 'expired'])
            ->with('parrain')
            ->first();

        if (!$invitationCode || !$invitationCode->isValid()) {
            return response()->json([
                'valid' => false,
                'message' => 'Code invalide, expiré ou limite atteinte.',
            ], 422);
        }

        return response()->json([
            'valid' => true,
            'message' => 'Code valide',
            'parrain' => [
                'id' => $invitationCode->parrain->id,
                'pseudonyme' => $invitationCode->parrain->pseudonyme,
                'email' => $invitationCode->parrain->email,
            ],
            'code_info' => [
                'uses' => $invitationCode->current_uses,
                'max_uses' => $invitationCode->max_uses,
                'is_master' => $invitationCode->is_master_code,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
