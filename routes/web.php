<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\Admin\LeadExportController;
use App\Http\Controllers\Parrain\DashboardController as ParrainDashboardController;
use App\Http\Controllers\WithdrawalController;
use App\Http\Controllers\Webhooks\MockPaymentWebhookController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

// Page d'accueil
Route::get('/', function () {
    return Inertia::render('welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home')->middleware('redirect.role');

Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');
Route::middleware(['auth', 'is.admin'])->group(function () {
    Route::get('/leads/export', LeadExportController::class)->name('leads.export');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/withdrawals', [WithdrawalController::class, 'store'])->name('withdrawals.store');
});

Route::post('/webhooks/payments/mock', MockPaymentWebhookController::class)->name('webhooks.payments.mock');

// Routes d'authentification PopSpace (personnalisées)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.store');
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->name('register.store');
});

// Routes authentifiées
Route::middleware(['auth'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/email/verify', function (Request $request) {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended($request->user()->dashboardRoute());
        }

        return response('Verification required');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();

        return redirect()->intended($request->user()->dashboardRoute() . '?verified=1');
    })->middleware(['signed'])->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended($request->user()->dashboardRoute());
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    })->middleware(['throttle:6,1'])->name('verification.send');

    // Dashboard Influenceur (utilisateurs normaux)
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Routes POP PARRAIN
    Route::middleware(['parrain'])->prefix('parrain')->group(function () {
        Route::get('/dashboard', [ParrainDashboardController::class, 'index'])->name('parrain.dashboard');
        Route::get('/filleuls', [ParrainDashboardController::class, 'filleuls'])->name('parrain.filleuls');
        Route::get('/commissions', [ParrainDashboardController::class, 'commissions'])->name('parrain.commissions');
        Route::post('/codes/generate', [ParrainDashboardController::class, 'generateCode'])->name('parrain.codes.generate');
    });
});

require __DIR__.'/settings.php';
