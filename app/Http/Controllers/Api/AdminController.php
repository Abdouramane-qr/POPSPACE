<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\InvitationCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /**
     * Get all users with pending status
     */
    public function getPendingUsers(Request $request)
    {
        $users = User::with('profile')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'users' => $users
        ]);
    }

    /**
     * Validate a user (approve)
     */
    public function validateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->status !== 'pending') {
            return response()->json([
                'message' => 'Cet utilisateur n\'est pas en attente de validation'
            ], 422);
        }

        $user->update(['status' => 'active']);

        return response()->json([
            'user' => $user,
            'message' => 'Utilisateur validé avec succès'
        ]);
    }

    /**
     * Reject a user
     */
    public function rejectUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->status !== 'pending') {
            return response()->json([
                'message' => 'Cet utilisateur n\'est pas en attente de validation'
            ], 422);
        }

        $user->update(['status' => 'rejected']);

        return response()->json([
            'user' => $user,
            'message' => 'Utilisateur rejeté'
        ]);
    }

    /**
     * Get all invitation codes
     */
    public function getInvitations(Request $request)
    {
        $invitations = InvitationCode::orderBy('created_at', 'desc')->get();

        return response()->json([
            'invitations' => $invitations
        ]);
    }

    /**
     * Generate a new invitation code
     */
    public function generateInvitation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'max_uses' => 'required|integer|min:1',
            'expires_at' => 'required|date|after:today',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Generate unique code
        do {
            $code = strtoupper(Str::random(8));
        } while (InvitationCode::where('code', $code)->exists());

        $invitation = InvitationCode::create([
            'id' => Str::uuid(),
            'code' => $code,
            'status' => 'unused',
            'max_uses' => $request->max_uses,
            'current_uses' => 0,
            'expires_at' => $request->expires_at,
        ]);

        return response()->json([
            'invitation' => $invitation,
            'message' => 'Code d\'invitation généré avec succès'
        ], 201);
    }

    /**
     * Revoke an invitation code
     */
    public function revokeInvitation(Request $request, $id)
    {
        $invitation = InvitationCode::findOrFail($id);

        if ($invitation->status === 'revoked') {
            return response()->json([
                'message' => 'Ce code est déjà révoqué'
            ], 422);
        }

        $invitation->update(['status' => 'revoked']);

        return response()->json([
            'invitation' => $invitation,
            'message' => 'Code d\'invitation révoqué'
        ]);
    }

    /**
     * Get admin dashboard statistics
     */
    public function getStats(Request $request)
    {
        $stats = [
            // Users stats
            'total_users' => User::count(),
            'active_users' => User::where('status', 'active')->count(),
            'pending_users' => User::where('status', 'pending')->count(),
            'rejected_users' => User::where('status', 'rejected')->count(),
            'suspended_users' => User::where('status', 'suspended')->count(),

            // Invitation codes stats
            'total_invitations' => InvitationCode::count(),
            'active_invitations' => InvitationCode::where('status', 'unused')
                ->where('expires_at', '>', now())
                ->count(),
            'used_invitations' => InvitationCode::where('status', 'used')->count(),
            'expired_invitations' => InvitationCode::where('status', 'expired')->count(),
            'revoked_invitations' => InvitationCode::where('status', 'revoked')->count(),

            // Recent activity
            'new_users_today' => User::whereDate('created_at', today())->count(),
            'new_users_this_week' => User::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'new_users_this_month' => User::whereMonth('created_at', now()->month)->count(),

            // Social accounts stats
            'total_social_accounts' => \DB::table('social_accounts')->count(),
            'verified_social_accounts' => \DB::table('social_accounts')->where('is_verified', true)->count(),
        ];

        return response()->json($stats);
    }
}
