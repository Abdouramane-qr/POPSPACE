<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\SocialAccountController;
use App\Http\Controllers\Api\InvitationController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\OpportunityController;
use App\Http\Controllers\Api\CollaborationController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ParrainController;
use App\Http\Controllers\Api\Admin\ParrainageAdminController;

// Public routes
Route::post('/auth/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('/auth/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1');
Route::post('/auth/verify-invitation-code', [AuthController::class, 'verifyInvitationCode'])->middleware('throttle:20,1');

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::get('/auth/check-admin', [AuthController::class, 'checkAdmin']);
    Route::post('/auth/update-password', [AuthController::class, 'updatePassword']);

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::post('/profile/avatar', [ProfileController::class, 'uploadAvatar']);
    Route::get('/profile/stats', [ProfileController::class, 'stats']);

    // Social Account routes
    Route::get('/social-accounts', [SocialAccountController::class, 'index']);
    Route::post('/social-accounts', [SocialAccountController::class, 'store']);
    Route::put('/social-accounts/{id}', [SocialAccountController::class, 'update']);
    Route::delete('/social-accounts/{id}', [SocialAccountController::class, 'destroy']);
    Route::post('/social-accounts/upload-proof', [SocialAccountController::class, 'uploadProof']);

    // Notification routes
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::put('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::put('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);
    Route::post('/notifications', [NotificationController::class, 'store']); // For testing

    // Invitation routes (admin only - we'll add middleware later)
    Route::get('/invitations', [InvitationController::class, 'index']);
    Route::post('/invitations', [InvitationController::class, 'create']);

    // Opportunity routes (user)
    Route::get('/opportunities', [OpportunityController::class, 'index']);
    Route::get('/opportunities/{id}', [OpportunityController::class, 'show']);
    Route::post('/opportunities/{id}/apply', [OpportunityController::class, 'apply'])->middleware('active.user');
    Route::get('/my-applications', [OpportunityController::class, 'myApplications']);
    Route::post('/my-opportunities', [OpportunityController::class, 'store'])->middleware('active.user');
    Route::put('/my-opportunities/{id}', [OpportunityController::class, 'update'])->middleware('active.user');
    Route::delete('/my-opportunities/{id}', [OpportunityController::class, 'destroy'])->middleware('active.user');
    Route::get('/my-opportunities', [OpportunityController::class, 'myOpportunities']);

    // Collaboration routes (user)
    Route::get('/collaborations', [CollaborationController::class, 'index']);
    Route::get('/collaborations/{id}', [CollaborationController::class, 'show']);
    Route::post('/collaborations/{id}/submit-deliverable', [CollaborationController::class, 'submitDeliverable'])->middleware('active.user');
    Route::put('/collaborations/{id}/complete', [CollaborationController::class, 'complete'])->middleware('active.user');
    Route::post('/collaborations/{id}/rate', [CollaborationController::class, 'rate'])->middleware('active.user');

    // Payment routes (user)
    Route::get('/balance', [PaymentController::class, 'getBalance']);
    Route::get('/earnings', [PaymentController::class, 'getEarningsHistory']);
    Route::post('/withdrawal-requests', [PaymentController::class, 'requestWithdrawal'])->middleware('active.user');
    Route::get('/withdrawal-requests', [PaymentController::class, 'getWithdrawalRequests']);
    Route::delete('/withdrawal-requests/{id}', [PaymentController::class, 'cancelWithdrawalRequest'])->middleware('active.user');

    // Admin routes (protected by IsAdmin middleware)
    Route::middleware('is.admin')->prefix('admin')->group(function () {
        // User management
        Route::get('/users/pending', [AdminController::class, 'getPendingUsers']);
        Route::put('/users/{id}/validate', [AdminController::class, 'validateUser']);
        Route::put('/users/{id}/reject', [AdminController::class, 'rejectUser']);

        // Invitation management
        Route::get('/invitations', [AdminController::class, 'getInvitations']);
        Route::post('/invitations', [AdminController::class, 'generateInvitation']);
        Route::delete('/invitations/{id}', [AdminController::class, 'revokeInvitation']);

        // Dashboard stats
        Route::get('/stats', [AdminController::class, 'getStats']);

        // Opportunity management
        Route::get('/opportunities', [\App\Http\Controllers\Api\Admin\OpportunityController::class, 'index']);
        Route::post('/opportunities', [\App\Http\Controllers\Api\Admin\OpportunityController::class, 'store']);
        Route::get('/opportunities/{id}', [\App\Http\Controllers\Api\Admin\OpportunityController::class, 'show']);
        Route::put('/opportunities/{id}', [\App\Http\Controllers\Api\Admin\OpportunityController::class, 'update']);
        Route::delete('/opportunities/{id}', [\App\Http\Controllers\Api\Admin\OpportunityController::class, 'destroy']);

        // Application management
        Route::get('/opportunities/{opportunityId}/applications', [\App\Http\Controllers\Api\Admin\OpportunityController::class, 'listApplications']);
        Route::put('/applications/{applicationId}/review', [\App\Http\Controllers\Api\Admin\OpportunityController::class, 'reviewApplication']);

        // Collaboration management
        Route::get('/collaborations', [\App\Http\Controllers\Api\Admin\CollaborationController::class, 'index']);
        Route::get('/collaborations/{id}', [\App\Http\Controllers\Api\Admin\CollaborationController::class, 'show']);
        Route::put('/collaborations/{id}/validate-deliverable', [\App\Http\Controllers\Api\Admin\CollaborationController::class, 'validateDeliverable']);

        // Payment management
        Route::get('/payments/pending-earnings', [\App\Http\Controllers\Api\Admin\PaymentController::class, 'pendingEarnings']);
        Route::put('/payments/{id}/approve-earnings', [\App\Http\Controllers\Api\Admin\PaymentController::class, 'approveEarnings']);
        Route::get('/payments/pending-withdrawals', [\App\Http\Controllers\Api\Admin\PaymentController::class, 'pendingWithdrawals']);
        Route::put('/payments/withdrawal-requests/{id}/process', [\App\Http\Controllers\Api\Admin\PaymentController::class, 'processWithdrawal']);
        Route::get('/payments', [\App\Http\Controllers\Api\Admin\PaymentController::class, 'allPayments']);
        Route::get('/payments/stats', [\App\Http\Controllers\Api\Admin\PaymentController::class, 'paymentStats']);

        // Parrainage system management
        Route::post('/parrains', [ParrainageAdminController::class, 'createParrain']);
        Route::get('/parrains', [ParrainageAdminController::class, 'listParrains']);
        Route::get('/parrains/{id}/stats', [ParrainageAdminController::class, 'parrainStats']);
        Route::get('/commissions/pending', [ParrainageAdminController::class, 'pendingCommissions']);
        Route::post('/commissions/pay', [ParrainageAdminController::class, 'payCommissions']);
        Route::get('/parrainages/stats', [ParrainageAdminController::class, 'globalStats']);
    });

    // Parrain routes (POP PARRAIN only)
    Route::middleware('parrain')->prefix('parrain')->group(function () {
        Route::get('/dashboard', [ParrainController::class, 'dashboard']);
        Route::get('/stats', [ParrainController::class, 'stats']);
        Route::get('/filleuls', [ParrainController::class, 'mesFilleuls']);
        Route::get('/filleuls/{id}', [ParrainController::class, 'filleulDetails']);
        Route::get('/commissions', [ParrainController::class, 'mesCommissions']);
        Route::post('/codes', [ParrainController::class, 'genererCode']);
        Route::get('/codes', [ParrainController::class, 'mesCodes']);
        Route::get('/opportunities/pending', [ParrainController::class, 'pendingOpportunities']);
        Route::put('/opportunities/{id}/approve', [ParrainController::class, 'approveOpportunity']);
        Route::put('/opportunities/{id}/reject', [ParrainController::class, 'rejectOpportunity']);
    });
});
