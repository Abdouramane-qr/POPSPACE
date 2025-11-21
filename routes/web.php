<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Parrain\DashboardController as ParrainDashboardController;

// Page d'accueil
Route::get('/', function () {
    return Inertia::render('welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home')->middleware('redirect.role');

// Routes d'authentification PopSpace (personnalisées)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

// Routes authentifiées
Route::middleware(['auth'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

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
