<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\InvitationCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Register a new user
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:users,email',
            'password' => ['required', Password::min(8)->mixedCase()->numbers()],
            'pseudonyme' => ['required', 'string', 'min:3', 'max:30', 'unique:users,pseudonyme', 'regex:/^[a-zA-Z0-9_-]+$/'],
            'invitationCode' => 'required|string',
            'nom' => 'required|string',
            'prenoms' => 'required|string',
            'anneeNaissance' => 'nullable|integer|min:1900|max:' . date('Y'),
            'pays' => 'required|in:BF,CI,ML,SN,NE,TG,BJ',
            'ville' => 'nullable|string',
            'quartier' => 'nullable|string',
            'adresseComplete' => 'nullable|string',
            'profession' => 'nullable|in:eleve,entrepreneur,fonctionnaire',
            'domaineSpecifique' => 'nullable|string',
            'numeroPaiementMobile' => 'nullable|string',
            'newsletterConsent' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Verify invitation code
        $invitation = InvitationCode::where('code', $request->invitationCode)->first();

        if (!$invitation || !$invitation->isValid()) {
            return response()->json([
                'message' => 'Code d\'invitation invalide ou expiré',
                'errors' => ['invitationCode' => ['Code d\'invitation invalide']]
            ], 422);
        }

        // Create user
        $user = User::create([
            'id' => Str::uuid(),
            'email' => strtolower(trim($request->email)),
            'pseudonyme' => trim($request->pseudonyme),
            'password' => Hash::make($request->password),
            'status' => 'pending',
            'email_verified' => false,
            'profile_completed' => false,
            'invitation_code' => $request->invitationCode,
        ]);

        // Create user profile
        UserProfile::create([
            'id' => Str::uuid(),
            'user_id' => $user->id,
            'nom' => $request->nom,
            'prenoms' => $request->prenoms,
            'annee_naissance' => $request->anneeNaissance,
            'pays' => $request->pays,
            'ville' => $request->ville,
            'quartier' => $request->quartier,
            'adresse_complete' => $request->adresseComplete,
            'profession' => $request->profession,
            'domaine_specifique' => $request->domaineSpecifique,
            'numero_paiement_mobile' => $request->numeroPaiementMobile,
            'newsletter_consent' => $request->newsletterConsent ?? false,
        ]);

        // Update invitation code
        $invitation->update([
            'status' => 'used',
            'used_by' => $user->id,
            'current_uses' => $invitation->current_uses + 1,
        ]);

        // Create sanctum token
        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'user' => $user->load('profile'),
            'token' => $token,
            'message' => 'Compte créé avec succès'
        ], 201);
    }

    /**
     * Login user
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
            'rememberMe' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('email', strtolower(trim($request->email)))->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Email ou mot de passe incorrect',
            ], 401);
        }

        // Update last login
        $user->update(['last_login_at' => now()]);

        // Create token
        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'user' => $user->load('profile'),
            'token' => $token,
            'message' => 'Connexion réussie'
        ]);
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie'
        ]);
    }

    /**
     * Get current authenticated user
     */
    public function me(Request $request)
    {
        return response()->json([
            'user' => $request->user()->load(['profile', 'socialAccounts'])
        ]);
    }

    /**
     * Verify invitation code
     */
    public function verifyInvitationCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Code requis',
                'errors' => $validator->errors()
            ], 422);
        }

        $invitation = InvitationCode::where('code', $request->code)
            ->whereNotNull('parrain_id')
            ->whereNotIn('status', ['revoked', 'expired'])
            ->with('parrain')
            ->first();

        if (!$invitation) {
            return response()->json([
                'valid' => false,
                'message' => 'Code d\'invitation invalide ou révoqué'
            ], 200);
        }

        // Utiliser la méthode isValid() qui gère correctement les codes master
        if (!$invitation->isValid()) {
            return response()->json([
                'valid' => false,
                'message' => 'Code invalide, expiré ou limite atteinte'
            ], 200);
        }

        return response()->json([
            'valid' => true,
            'message' => 'Code valide',
            'parrain' => [
                'id' => $invitation->parrain->id,
                'pseudonyme' => $invitation->parrain->pseudonyme,
                'email' => $invitation->parrain->email,
            ],
            'code_info' => [
                'uses' => $invitation->current_uses,
                'max_uses' => $invitation->max_uses,
                'is_master' => $invitation->is_master_code,
            ],
        ]);
    }

    /**
     * Request password reset
     */
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Email invalide',
                'errors' => $validator->errors()
            ], 422);
        }

        // In a real app, send password reset email
        // For now, just return success

        return response()->json([
            'message' => 'Email de réinitialisation envoyé',
            'success' => true
        ]);
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'newPassword' => ['required', Password::min(8)->mixedCase()->numbers()],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $request->user()->update([
            'password' => Hash::make($request->newPassword)
        ]);

        return response()->json([
            'message' => 'Mot de passe mis à jour avec succès',
            'success' => true
        ]);
    }

    /**
     * Check if current user is admin
     */
    public function checkAdmin(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        return response()->json([
            'is_admin' => $isAdmin
        ]);
    }
}
