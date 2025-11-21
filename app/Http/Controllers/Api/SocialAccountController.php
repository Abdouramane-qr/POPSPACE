<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SocialAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SocialAccountController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'social_accounts' => $request->user()->socialAccounts
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'platform' => 'required|in:snapchat,whatsapp,instagram,facebook',
            'platform_username' => 'required|string',
            'followers_count' => 'required|integer|min:0',
            'story_views_count' => 'required|integer|min:0',
            'screenshot_url' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if account already exists
        $exists = $request->user()->socialAccounts()
            ->where('platform', $request->platform)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Un compte pour cette plateforme existe déjà'
            ], 422);
        }

        $account = SocialAccount::create([
            'id' => Str::uuid(),
            'user_id' => $request->user()->id,
            'platform' => $request->platform,
            'platform_username' => $request->platform_username,
            'followers_count' => $request->followers_count,
            'story_views_count' => $request->story_views_count,
            'screenshot_url' => $request->screenshot_url,
            'is_verified' => false,
            'is_active' => true,
        ]);

        return response()->json([
            'social_account' => $account,
            'message' => 'Compte social ajouté avec succès'
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $account = SocialAccount::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $validator = Validator::make($request->all(), [
            'platform_username' => 'sometimes|string',
            'followers_count' => 'sometimes|integer|min:0',
            'story_views_count' => 'sometimes|integer|min:0',
            'screenshot_url' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $account->update($request->all());

        return response()->json([
            'social_account' => $account,
            'message' => 'Compte social mis à jour avec succès'
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $account = SocialAccount::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $account->delete();

        return response()->json([
            'message' => 'Compte social supprimé avec succès'
        ]);
    }

    /**
     * Upload screenshot for social proof
     */
    public function uploadProof(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'proof' => 'required|image|mimes:jpeg,jpg,png,gif|max:5120', // 5MB max
            'platform' => 'required|in:snapchat,whatsapp,instagram,facebook',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('proof');
            $userId = $request->user()->id;
            $platform = $request->platform;

            // Generate unique filename
            $extension = $file->getClientOriginalExtension();
            $filename = $userId . '_' . $platform . '_' . time() . '.' . $extension;

            // Store in public/storage/social-proofs directory
            $path = $file->storeAs('social-proofs', $filename, 'public');

            // Generate public URL
            $url = asset('storage/' . $path);

            return response()->json([
                'proof_url' => $url,
                'message' => 'Screenshot uploadé avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de l\'upload du screenshot',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
