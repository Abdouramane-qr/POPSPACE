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
        $request->validate([
            'telephone' => ['required', 'string'],
            'password' => ['required'],
        ]);

        // Tenter la connexion avec le téléphone
        $credentials = [
            'telephone' => $request->telephone,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->isAdmin()) return redirect()->intended('/admin');
            if ($user->isParrain()) return redirect()->intended(route('parrain.dashboard'));
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['telephone' => 'Numéro de téléphone ou mot de passe incorrect.'])->onlyInput('telephone');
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
            'email' => ['required', 'email', 'unique:users'],
            'telephone' => ['required', 'string', 'max:20'],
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
        if ($user->isAdmin()) {
            return redirect('/admin')->with('success', 'Inscription réussie ! Bienvenue sur POPSPACE.');
        }

        if ($user->isParrain()) {
            return redirect()->route('parrain.dashboard')->with('success', 'Inscription réussie ! Bienvenue sur POPSPACE. Votre compte est en attente de validation par notre équipe.');
        }

        return redirect()->route('dashboard')->with('success', 'Inscription réussie ! Bienvenue sur POPSPACE. Votre compte est en attente de validation par notre équipe.');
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
