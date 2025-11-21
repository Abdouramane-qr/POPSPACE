# 🎯 POPSPACE - SYSTÈME POP PARRAIN COMPLET
## Implémentation du 3ème Type de Compte

---

## 📊 STRUCTURE À 3 NIVEAUX

```
┌─────────────────────────────────────────────┐
│           ADMIN (Super Admin)               │
│  - Gère toute la plateforme                 │
│  - Valide POP PARRAINS                      │
│  - Voit tous les utilisateurs               │
│  - Gère campagnes globales                  │
└─────────────────────────────────────────────┘
                    │
                    │ crée et valide
                    ▼
┌─────────────────────────────────────────────┐
│        POP PARRAIN (Gestionnaire)           │
│  - Génère codes POPP pour ses filleuls      │
│  - Recrute influenceurs                     │
│  - Gère son réseau de filleuls              │
│  - Reçoit commissions sur gains filleuls    │
│  - Dashboard dédié                          │
└─────────────────────────────────────────────┘
                    │
                    │ génère codes POPP
                    ▼
┌─────────────────────────────────────────────┐
│        INFLUENCEUR (Utilisateur)            │
│  - S'inscrit avec code POPP                 │
│  - A obligatoirement UN parrain             │
│  - Postule campagnes                        │
│  - Reçoit paiements (parrain touche %)      │
└─────────────────────────────────────────────┘
```

---

## 🗄️ MODIFICATIONS BASE DE DONNÉES

### ÉTAPE 1 : Modifier `user_roles` pour 3 rôles

**PROMPT:**

```
POPSPACE - Je dois AJOUTER un 3ème rôle à mon système existant.

⚠️ CONTEXTE ACTUEL:
Ma table user_roles a 2 rôles: 'admin' et 'user'

Je veux AJOUTER le rôle 'parrain' (POP PARRAIN).

CRÉE CETTE MIGRATION:

**database/migrations/2025_01_XX_add_parrain_role.php**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Ajouter 'parrain' à l'enum existant
        DB::statement("ALTER TYPE user_role_enum ADD VALUE IF NOT EXISTS 'parrain'");
        
        // Note: En PostgreSQL, on ne peut pas supprimer de valeurs enum
        // Les 3 valeurs seront: 'admin', 'user', 'parrain'
    }

    public function down()
    {
        // On ne peut pas rollback un ajout d'enum value en PostgreSQL
        // Il faudrait recréer l'enum complet
        throw new Exception('Cannot rollback enum value addition');
    }
};
```

Génère la migration complète.
```

---

### ÉTAPE 2 : Créer table `parrainages` (relations parrain-filleul)

**PROMPT:**

```
POPSPACE - Crée une NOUVELLE table pour gérer les relations de parrainage.

NOUVELLE TABLE: **parrainages**

Spécifications:
- id (uuid, primary)
- parrain_id (uuid, FK users) -- Le POP PARRAIN
- filleul_id (uuid, unique, FK users) -- L'influenceur parrainé
- invitation_code (string, FK invitation_codes.code) -- Code utilisé
- commission_rate (decimal(5,2), default 10.00) -- % commission (ex: 10%)
- total_earned_by_filleul (integer, default 0) -- Total gagné par le filleul
- total_commission_earned (integer, default 0) -- Total commission du parrain
- status (enum: active, inactive, suspended) -- Status relation
- parrainee_at (timestamp) -- Date du parrainage
- created_at (timestamp)
- updated_at (timestamp)

Contraintes:
- UNIQUE(filleul_id) -- Un influenceur ne peut avoir qu'UN SEUL parrain
- INDEX(parrain_id, status)
- INDEX(filleul_id)

CRÉE: **database/migrations/2025_01_XX_create_parrainages_table.php**

```php
Schema::create('parrainages', function (Blueprint $table) {
    $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
    $table->uuid('parrain_id');
    $table->uuid('filleul_id')->unique();
    $table->string('invitation_code');
    $table->decimal('commission_rate', 5, 2)->default(10.00); // 10%
    $table->integer('total_earned_by_filleul')->default(0);
    $table->integer('total_commission_earned')->default(0);
    $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
    $table->timestamp('parrainee_at')->useCurrent();
    $table->timestamps();

    // Foreign keys
    $table->foreign('parrain_id')->references('id')->on('users')->onDelete('cascade');
    $table->foreign('filleul_id')->references('id')->on('users')->onDelete('cascade');
    $table->foreign('invitation_code')->references('code')->on('invitation_codes');

    // Indexes
    $table->index(['parrain_id', 'status']);
    $table->index('filleul_id');
});
```

Génère la migration complète.
```

---

### ÉTAPE 3 : Modifier table `invitation_codes` (ajouter parrain_id)

**PROMPT:**

```
POPSPACE - MODIFIE la table invitation_codes existante pour ajouter le parrain.

⚠️ IMPORTANT: C'est une modification de table existante (ALTER TABLE).

Actuellement invitation_codes a:
- id, code, status, generated_by, used_by, expires_at, max_uses, etc.

Je veux AJOUTER une colonne:
- parrain_id (uuid nullable, FK users) -- Le POP PARRAIN qui a généré ce code

CRÉE: **database/migrations/2025_01_XX_add_parrain_id_to_invitation_codes.php**

```php
Schema::table('invitation_codes', function (Blueprint $table) {
    $table->uuid('parrain_id')->nullable()->after('generated_by');
    $table->foreign('parrain_id')->references('id')->on('users')->onDelete('set null');
    $table->index('parrain_id');
});
```

Génère la migration complète avec up() et down().
```

---

### ÉTAPE 4 : Créer table `commissions` (historique commissions)

**PROMPT:**

```
POPSPACE - Crée une NOUVELLE table pour tracker les commissions des parrains.

NOUVELLE TABLE: **commissions**

Spécifications:
- id (uuid, primary)
- parrain_id (uuid, FK users)
- filleul_id (uuid, FK users)
- payment_id (uuid, FK payments) -- Paiement source du filleul
- amount_earned_by_filleul (integer) -- Montant gagné par filleul
- commission_rate (decimal(5,2)) -- % appliqué
- commission_amount (integer) -- Montant commission
- status (enum: pending, paid, cancelled)
- paid_at (timestamp nullable)
- created_at (timestamp)
- updated_at (timestamp)

Indexes:
- INDEX(parrain_id, status)
- INDEX(filleul_id)
- INDEX(payment_id)

CRÉE: **database/migrations/2025_01_XX_create_commissions_table.php**

```php
Schema::create('commissions', function (Blueprint $table) {
    $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
    $table->uuid('parrain_id');
    $table->uuid('filleul_id');
    $table->uuid('payment_id');
    $table->integer('amount_earned_by_filleul');
    $table->decimal('commission_rate', 5, 2);
    $table->integer('commission_amount');
    $table->enum('status', ['pending', 'paid', 'cancelled'])->default('pending');
    $table->timestamp('paid_at')->nullable();
    $table->timestamps();

    $table->foreign('parrain_id')->references('id')->on('users')->onDelete('cascade');
    $table->foreign('filleul_id')->references('id')->on('users')->onDelete('cascade');
    $table->foreign('payment_id')->references('id')->on('payments')->onDelete('cascade');

    $table->index(['parrain_id', 'status']);
    $table->index('filleul_id');
    $table->index('payment_id');
});
```

Génère la migration complète.
```

---

## 🔧 MODELS & SERVICES

### ÉTAPE 5 : Créer Model Parrainage

**PROMPT:**

```
POPSPACE - Crée le NOUVEAU model Parrainage.

NOUVEAU FICHIER: **app/Models/Parrainage.php**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasUuid;

class Parrainage extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'parrain_id',
        'filleul_id',
        'invitation_code',
        'commission_rate',
        'total_earned_by_filleul',
        'total_commission_earned',
        'status',
        'parrainee_at'
    ];

    protected $casts = [
        'commission_rate' => 'decimal:2',
        'total_earned_by_filleul' => 'integer',
        'total_commission_earned' => 'integer',
        'parrainee_at' => 'datetime'
    ];

    // Relations
    public function parrain()
    {
        return $this->belongsTo(User::class, 'parrain_id');
    }

    public function filleul()
    {
        return $this->belongsTo(User::class, 'filleul_id');
    }

    public function invitationCode()
    {
        return $this->belongsTo(InvitationCode::class, 'invitation_code', 'code');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByParrain($query, $parrainId)
    {
        return $query->where('parrain_id', $parrainId);
    }

    // Méthodes métier
    public function calculateCommission($amount)
    {
        return round(($amount * $this->commission_rate) / 100);
    }

    public function addEarnings($amount)
    {
        $commission = $this->calculateCommission($amount);

        $this->increment('total_earned_by_filleul', $amount);
        $this->increment('total_commission_earned', $commission);

        return $commission;
    }

    public function deactivate()
    {
        $this->update(['status' => 'inactive']);
    }

    // Accessors
    public function getCommissionRatePercentAttribute()
    {
        return $this->commission_rate . '%';
    }
}
```

Génère le fichier complet.
```

---

### ÉTAPE 6 : Créer Model Commission

**PROMPT:**

```
POPSPACE - Crée le NOUVEAU model Commission.

NOUVEAU FICHIER: **app/Models/Commission.php**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasUuid;

class Commission extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'parrain_id',
        'filleul_id',
        'payment_id',
        'amount_earned_by_filleul',
        'commission_rate',
        'commission_amount',
        'status',
        'paid_at'
    ];

    protected $casts = [
        'amount_earned_by_filleul' => 'integer',
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'integer',
        'paid_at' => 'datetime'
    ];

    // Relations
    public function parrain()
    {
        return $this->belongsTo(User::class, 'parrain_id');
    }

    public function filleul()
    {
        return $this->belongsTo(User::class, 'filleul_id');
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeByParrain($query, $parrainId)
    {
        return $query->where('parrain_id', $parrainId);
    }

    // Méthodes métier
    public function markAsPaid()
    {
        $this->update([
            'status' => 'paid',
            'paid_at' => now()
        ]);
    }

    public function cancel()
    {
        $this->update(['status' => 'cancelled']);
    }
}
```

Génère le fichier complet.
```

---

### ÉTAPE 7 : Modifier Model User (ajouter relations parrainage)

**PROMPT:**

```
POPSPACE - MODIFIE le Model User existant pour ajouter relations parrainage.

⚠️ IMPORTANT: Ajoute UNIQUEMENT ces relations, ne change rien d'autre.

Fichier: **app/Models/User.php**

AJOUTE ces méthodes APRÈS les relations existantes:

```php
// ==========================================
// RELATIONS PARRAINAGE (Nouveau système)
// ==========================================

/**
 * Parrainage si cet utilisateur est un filleul
 */
public function parrainage()
{
    return $this->hasOne(Parrainage::class, 'filleul_id');
}

/**
 * Son parrain (si il en a un)
 */
public function parrain()
{
    return $this->hasOneThrough(
        User::class,
        Parrainage::class,
        'filleul_id', // FK sur parrainages
        'id', // PK sur users
        'id', // PK sur users (this)
        'parrain_id' // FK sur parrainages
    );
}

/**
 * Ses filleuls (si c'est un parrain)
 */
public function filleuls()
{
    return $this->hasMany(Parrainage::class, 'parrain_id');
}

/**
 * Commissions reçues (si c'est un parrain)
 */
public function commissionsRecues()
{
    return $this->hasMany(Commission::class, 'parrain_id');
}

/**
 * Commissions générées pour son parrain (si c'est un filleul)
 */
public function commissionsGenerees()
{
    return $this->hasMany(Commission::class, 'filleul_id');
}

// ==========================================
// MÉTHODES HELPER PARRAINAGE
// ==========================================

/**
 * Vérifier si l'user est un parrain
 */
public function isParrain()
{
    return $this->role && $this->role->role === 'parrain';
}

/**
 * Vérifier si l'user a un parrain
 */
public function hasParrain()
{
    return $this->parrainage()->exists();
}

/**
 * Obtenir le parrain
 */
public function getParrain()
{
    return $this->parrainage?->parrain;
}

/**
 * Stats parrain (si c'est un parrain)
 */
public function getParrainStats()
{
    if (!$this->isParrain()) {
        return null;
    }

    return [
        'total_filleuls' => $this->filleuls()->count(),
        'filleuls_actifs' => $this->filleuls()->where('status', 'active')->count(),
        'total_commissions' => $this->commissionsRecues()->sum('commission_amount'),
        'commissions_pending' => $this->commissionsRecues()->where('status', 'pending')->sum('commission_amount'),
        'commissions_paid' => $this->commissionsRecues()->where('status', 'paid')->sum('commission_amount')
    ];
}
```

Génère uniquement la partie à AJOUTER au fichier User.php existant.
```

---

### ÉTAPE 8 : Créer Service ParrainageService

**PROMPT:**

```
POPSPACE - Crée le NOUVEAU service pour gérer le système de parrainage.

NOUVEAU FICHIER: **app/Services/ParrainageService.php**

```php
<?php

namespace App\Services;

use App\Models\User;
use App\Models\Parrainage;
use App\Models\Commission;
use App\Models\InvitationCode;
use App\Models\Payment;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ParrainageService
{
    /**
     * Créer relation de parrainage lors de l'inscription
     */
    public function createParrainage($filleulId, $invitationCode)
    {
        $code = InvitationCode::where('code', $invitationCode)->first();

        if (!$code || !$code->parrain_id) {
            throw new \Exception('Code invalide ou sans parrain associé');
        }

        $parrainage = Parrainage::create([
            'parrain_id' => $code->parrain_id,
            'filleul_id' => $filleulId,
            'invitation_code' => $invitationCode,
            'commission_rate' => 10.00, // 10% par défaut
            'status' => 'active',
            'parrainee_at' => now()
        ]);

        // Notification au parrain
        Notification::create([
            'user_id' => $code->parrain_id,
            'title' => '🎉 Nouveau filleul !',
            'message' => 'Un nouvel influenceur a rejoint votre réseau avec votre code ' . $invitationCode,
            'type' => 'new_filleul'
        ]);

        return $parrainage;
    }

    /**
     * Calculer et créer commission lors d'un paiement filleul
     */
    public function createCommission($paymentId)
    {
        $payment = Payment::findOrFail($paymentId);

        // Vérifier que c'est un earning (pas un withdrawal)
        if ($payment->type !== 'earning') {
            return null;
        }

        // Vérifier que le filleul a un parrain
        $parrainage = Parrainage::where('filleul_id', $payment->user_id)
            ->where('status', 'active')
            ->first();

        if (!$parrainage) {
            return null; // Pas de parrain = pas de commission
        }

        // Calculer commission
        $commissionAmount = $parrainage->calculateCommission($payment->amount);

        // Créer record commission
        $commission = Commission::create([
            'parrain_id' => $parrainage->parrain_id,
            'filleul_id' => $payment->user_id,
            'payment_id' => $payment->id,
            'amount_earned_by_filleul' => $payment->amount,
            'commission_rate' => $parrainage->commission_rate,
            'commission_amount' => $commissionAmount,
            'status' => 'pending'
        ]);

        // Mettre à jour totaux parrainage
        $parrainage->addEarnings($payment->amount);

        // Notification parrain
        Notification::create([
            'user_id' => $parrainage->parrain_id,
            'title' => '💰 Nouvelle commission',
            'message' => "Vous avez gagné {$commissionAmount} FCFA de commission sur les gains de votre filleul",
            'type' => 'commission_earned'
        ]);

        return $commission;
    }

    /**
     * Payer commission à un parrain (admin)
     */
    public function payCommission($commissionId, $adminId)
    {
        $commission = Commission::findOrFail($commissionId);

        if ($commission->status !== 'pending') {
            throw new \Exception('Cette commission a déjà été traitée');
        }

        DB::transaction(function() use ($commission, $adminId) {
            // Marquer commission comme payée
            $commission->markAsPaid();

            // Ajouter au solde du parrain (créer payment)
            Payment::create([
                'user_id' => $commission->parrain_id,
                'type' => 'earning',
                'amount' => $commission->commission_amount,
                'status' => 'completed',
                'processed_by' => $adminId,
                'processed_at' => now(),
                'completed_at' => now()
            ]);

            // Mettre à jour balance parrain
            $balance = app(PaymentService::class)->getUserBalance($commission->parrain_id);
            $balance->increment('available_balance', $commission->commission_amount);
            $balance->increment('total_earned', $commission->commission_amount);

            // Notification parrain
            Notification::create([
                'user_id' => $commission->parrain_id,
                'title' => '✅ Commission payée',
                'message' => "{$commission->commission_amount} FCFA ajoutés à votre solde",
                'type' => 'commission_paid'
            ]);
        });

        return $commission;
    }

    /**
     * Stats dashboard parrain
     */
    public function getParrainDashboard($parrainId)
    {
        $filleuls = Parrainage::where('parrain_id', $parrainId)
            ->with('filleul.profile')
            ->get();

        $commissions = Commission::where('parrain_id', $parrainId)->get();

        return [
            'total_filleuls' => $filleuls->count(),
            'filleuls_actifs' => $filleuls->where('status', 'active')->count(),
            'filleuls_list' => $filleuls,
            'commissions' => [
                'total' => $commissions->sum('commission_amount'),
                'pending' => $commissions->where('status', 'pending')->sum('commission_amount'),
                'paid' => $commissions->where('status', 'paid')->sum('commission_amount'),
                'recent' => $commissions->sortByDesc('created_at')->take(10)
            ],
            'this_month_earnings' => $commissions
                ->where('created_at', '>=', now()->startOfMonth())
                ->sum('commission_amount')
        ];
    }

    /**
     * Générer code invitation pour un parrain
     */
    public function generateCodeForParrain($parrainId, $maxUses = 1, $expiresInDays = 30)
    {
        $code = 'POPP' . now()->format('Y') . '-' . Str::upper(Str::random(6));

        $invitationCode = InvitationCode::create([
            'code' => $code,
            'status' => 'unused',
            'parrain_id' => $parrainId, // IMPORTANT: Lier au parrain
            'generated_by' => $parrainId,
            'expires_at' => now()->addDays($expiresInDays),
            'max_uses' => $maxUses,
            'current_uses' => 0
        ]);

        return $invitationCode;
    }
}
```

Génère le fichier complet avec docblocks.
```

---

## 🎨 CONTROLLERS & ROUTES

### ÉTAPE 9 : Créer ParrainController

**PROMPT:**

```
POPSPACE - Crée le NOUVEAU controller pour les POP PARRAINS.

NOUVEAU FICHIER: **app/Http/Controllers/ParrainController.php**

```php
<?php

namespace App\Http\Controllers;

use App\Services\ParrainageService;
use Illuminate\Http\Request;

class ParrainController extends Controller
{
    protected $parrainageService;

    public function __construct(ParrainageService $parrainageService)
    {
        $this->middleware(['auth:sanctum', 'parrain']); // Middleware à créer
        $this->parrainageService = $parrainageService;
    }

    /**
     * Dashboard parrain
     */
    public function dashboard()
    {
        $dashboard = $this->parrainageService->getParrainDashboard(auth()->id());

        return response()->json($dashboard);
    }

    /**
     * Liste mes filleuls
     */
    public function mesFilleuls()
    {
        $filleuls = auth()->user()->filleuls()
            ->with('filleul.profile', 'filleul.socialAccounts')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($filleuls);
    }

    /**
     * Détails d'un filleul
     */
    public function filleulDetails($filleulId)
    {
        $parrainage = auth()->user()->filleuls()
            ->with('filleul.profile', 'filleul.socialAccounts')
            ->where('filleul_id', $filleulId)
            ->firstOrFail();

        // Commissions générées par ce filleul
        $commissions = $parrainage->parrain->commissionsRecues()
            ->where('filleul_id', $filleulId)
            ->with('payment.collaboration.opportunity')
            ->get();

        return response()->json([
            'parrainage' => $parrainage,
            'commissions' => $commissions
        ]);
    }

    /**
     * Mes commissions
     */
    public function mesCommissions(Request $request)
    {
        $query = auth()->user()->commissionsRecues()
            ->with('filleul.profile', 'payment');

        // Filtres
        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->filleul_id) {
            $query->where('filleul_id', $request->filleul_id);
        }

        $commissions = $query->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($commissions);
    }

    /**
     * Générer code invitation
     */
    public function genererCode(Request $request)
    {
        $request->validate([
            'max_uses' => 'nullable|integer|min:1|max:100',
            'expires_in_days' => 'nullable|integer|min:1|max:365'
        ]);

        $code = $this->parrainageService->generateCodeForParrain(
            auth()->id(),
            $request->max_uses ?? 1,
            $request->expires_in_days ?? 30
        );

        return response()->json([
            'message' => 'Code généré avec succès',
            'code' => $code
        ], 201);
    }

    /**
     * Mes codes d'invitation
     */
    public function mesCodes()
    {
        $codes = auth()->user()->invitationCodes()
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($codes);
    }

    /**
     * Stats globales parrain
     */
    public function stats()
    {
        $stats = auth()->user()->getParrainStats();

        return response()->json($stats);
    }
}
```

Génère le fichier complet.
```

---

### ÉTAPE 10 : Créer Middleware IsParrain

**PROMPT:**

```
POPSPACE - Crée un NOUVEAU middleware pour protéger les routes parrain.

NOUVEAU FICHIER: **app/Http/Middleware/IsParrain.php**

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsParrain
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Non authentifié'], 401);
        }

        $user = auth()->user();

        // Vérifier que l'utilisateur a le rôle parrain
        if (!$user->role || $user->role->role !== 'parrain') {
            return response()->json([
                'error' => 'Accès réservé aux POP PARRAINS'
            ], 403);
        }

        return $next($request);
    }
}
```

AJOUTE dans **app/Http/Kernel.php** (section $middlewareAliases):

```php
'parrain' => \App\Http\Middleware\IsParrain::class,
```

Génère les 2 fichiers.
```

---

### ÉTAPE 11 : Ajouter Routes Parrain

**PROMPT:**

```
POPSPACE - AJOUTE les routes pour le système POP PARRAIN.

Dans **routes/api.php**, AJOUTE après les routes existantes:

```php
// ============================================
// ROUTES POP PARRAIN (Nouveau système)
// ============================================

Route::prefix('parrain')->middleware(['auth:sanctum', 'parrain'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\ParrainController::class, 'dashboard']);
    Route::get('/stats', [App\Http\Controllers\ParrainController::class, 'stats']);

    // Filleuls
    Route::get('/filleuls', [App\Http\Controllers\ParrainController::class, 'mesFilleuls']);
    Route::get('/filleuls/{id}', [App\Http\Controllers\ParrainController::class, 'filleulDetails']);

    // Commissions
    Route::get('/commissions', [App\Http\Controllers\ParrainController::class, 'mesCommissions']);

    // Codes d'invitation
    Route::post('/codes/
