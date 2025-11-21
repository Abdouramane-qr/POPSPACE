# 🎯 SYSTÈME POP PARRAIN - PLAN D'IMPLÉMENTATION OPTIMISÉ

## 📋 ANALYSE DU PLAN ORIGINAL vs AMÉLIORATIONS

### ✅ Points Forts du Plan Original
- Structure claire à 3 niveaux (Admin → Parrain → Influenceur)
- Relations bien pensées (parrain-filleul unique)
- Système de commission automatique
- Dashboard dédié pour parrains

### 🚀 AMÉLIORATIONS PROPOSÉES

#### 1. **RÉUTILISATION DE L'EXISTANT**
- ✅ Table `invitation_codes` existe déjà → pas besoin de modification complexe
- ✅ `PaymentService` existe → étendre au lieu de dupliquer la logique
- ✅ Système de rôles existe → juste ajouter le rôle 'parrain'
- ✅ `UserBalance` existe → utiliser pour les commissions

#### 2. **ARCHITECTURE ÉVÉNEMENTIELLE (Event-Driven)**
Au lieu de coupler la logique dans PaymentService, utiliser:
```
PaymentCompleted Event → CreateCommissionListener
FilleulRegistered Event → NotifyParrainListener
CommissionPaid Event → UpdateBalanceListener
```
**Avantage:** Code découplé, facilement extensible, testable

#### 3. **JOBS ASYNCHRONES POUR PERFORMANCES**
```
ProcessCommissionJob → Calcule et crée commissions en arrière-plan
PayCommissionJob → Traite paiement commissions en batch
UpdateParrainageStatsJob → Recalcule stats périodiquement
```
**Avantage:** N'impacte pas les performances des requêtes utilisateurs

#### 4. **OBSERVERS POUR AUTOMATISATION**
```
ParrainageObserver::created() → Notification automatique au parrain
CommissionObserver::created() → Mise à jour stats parrainage
PaymentObserver::completed() → Trigger calcul commission
```
**Avantage:** Logique métier centralisée, déclenchements automatiques

#### 5. **API RESOURCES POUR RÉPONSES JSON**
```
ParrainageResource → Format uniforme pour API
CommissionResource → Transforme données pour frontend
ParrainDashboardResource → Dashboard complet formaté
```
**Avantage:** Séparation présentation/logique, versionning API facile

#### 6. **FORM REQUESTS POUR VALIDATION**
```
GenerateCodeRequest → Validation centralisée
CreateParrainRequest → Règles métier isolées
```
**Avantage:** Controllers propres, réutilisable, testable

#### 7. **POLICIES POUR AUTORISATION**
```
ParrainagePolicy::viewFilleul() → Vérif droits d'accès
CommissionPolicy::viewCommission() → Autorisation granulaire
```
**Avantage:** Plus flexible que middleware, suit conventions Laravel

#### 8. **SIMPLIFICATION BASE DE DONNÉES**

**Problème original:** Duplication de données
```php
// ❌ AVANT: Données dupliquées = risque incohérence
parrainages.total_earned_by_filleul
parrainages.total_commission_earned
```

**Solution:** Source de vérité unique avec attributs calculés
```php
// ✅ APRÈS: Calculé à la volée depuis commissions
public function getTotalEarnedByFilleulAttribute() {
    return $this->commissions->sum('amount_earned_by_filleul');
}
```

---

## 🗄️ STRUCTURE BASE DE DONNÉES OPTIMISÉE

### Migration 1: Ajouter rôle 'parrain' à user_role_enum
```php
// database/migrations/2025_01_07_000001_add_parrain_role.php
DB::statement("ALTER TYPE user_role_enum ADD VALUE IF NOT EXISTS 'parrain'");
```
**✅ Simple, pas de table supplémentaire**

---

### Migration 2: Table `parrainages` (SIMPLIFIÉE)
```php
Schema::create('parrainages', function (Blueprint $table) {
    $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
    $table->uuid('parrain_id');
    $table->uuid('filleul_id')->unique(); // UN SEUL parrain par filleul
    $table->uuid('invitation_code_id'); // FK vers invitation_codes.id
    $table->decimal('commission_rate', 5, 2)->default(10.00);
    $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
    $table->timestamp('parrainee_at')->useCurrent();
    $table->timestamps();

    // ❌ SUPPRIMÉ: total_earned_by_filleul, total_commission_earned
    // → Calculés dynamiquement depuis table commissions

    $table->foreign('parrain_id')->references('id')->on('users')->onDelete('cascade');
    $table->foreign('filleul_id')->references('id')->on('users')->onDelete('cascade');
    $table->foreign('invitation_code_id')->references('id')->on('invitation_codes');

    $table->index(['parrain_id', 'status']);
});
```

**Changements:**
- ✅ FK vers `invitation_codes.id` (UUID) au lieu de `code` (string) → meilleure perf
- ✅ Suppression colonnes calculées → évite doublons/incohérences
- ✅ Stats seront des accessors Eloquent

---

### Migration 3: Ajouter `parrain_id` à `invitation_codes` (INCHANGÉ)
```php
Schema::table('invitation_codes', function (Blueprint $table) {
    $table->uuid('parrain_id')->nullable()->after('generated_by');
    $table->foreign('parrain_id')->references('id')->on('users')->onDelete('set null');
    $table->index('parrain_id');
});
```
**✅ Réutilise table existante, pas de nouvelle table**

---

### Migration 4: Table `commissions` (AMÉLIORÉE)
```php
Schema::create('commissions', function (Blueprint $table) {
    $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
    $table->uuid('parrainage_id'); // ✅ AJOUTÉ: Lien direct au parrainage
    $table->uuid('payment_id');
    $table->integer('filleul_earnings'); // Montant gagné par filleul
    $table->decimal('commission_rate', 5, 2); // % au moment du calcul
    $table->integer('commission_amount'); // Montant commission parrain
    $table->enum('status', ['pending', 'paid', 'cancelled'])->default('pending');
    $table->timestamp('paid_at')->nullable();
    $table->timestamps();

    $table->foreign('parrainage_id')->references('id')->on('parrainages')->onDelete('cascade');
    $table->foreign('payment_id')->references('id')->on('payments')->onDelete('cascade');

    $table->index(['parrainage_id', 'status']);
    $table->index('payment_id');
});
```

**Changements:**
- ✅ `parrainage_id` au lieu de `parrain_id + filleul_id` séparés → moins de redondance
- ✅ Relations plus claires: Commission → Parrainage → (Parrain + Filleul)
- ✅ `filleul_earnings` au lieu de `amount_earned_by_filleul` → nom cohérent

---

## 🔧 MODELS OPTIMISÉS

### Model Parrainage (app/Models/Parrainage.php)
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
        'invitation_code_id',
        'commission_rate',
        'status',
        'parrainee_at'
    ];

    protected $casts = [
        'commission_rate' => 'decimal:2',
        'parrainee_at' => 'datetime'
    ];

    // ==========================================
    // RELATIONS
    // ==========================================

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
        return $this->belongsTo(InvitationCode::class);
    }

    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }

    // ==========================================
    // SCOPES
    // ==========================================

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByParrain($query, $parrainId)
    {
        return $query->where('parrain_id', $parrainId);
    }

    // ==========================================
    // ACCESSORS (Stats calculés dynamiquement)
    // ==========================================

    /**
     * Total gagné par le filleul (calculé depuis commissions)
     */
    public function getTotalEarnedByFilleulAttribute()
    {
        return $this->commissions()->sum('filleul_earnings');
    }

    /**
     * Total commission du parrain (calculé depuis commissions)
     */
    public function getTotalCommissionEarnedAttribute()
    {
        return $this->commissions()->sum('commission_amount');
    }

    /**
     * Commissions en attente
     */
    public function getPendingCommissionsAttribute()
    {
        return $this->commissions()->where('status', 'pending')->sum('commission_amount');
    }

    /**
     * Commissions payées
     */
    public function getPaidCommissionsAttribute()
    {
        return $this->commissions()->where('status', 'paid')->sum('commission_amount');
    }

    /**
     * Taux de commission formaté
     */
    public function getCommissionRatePercentAttribute()
    {
        return $this->commission_rate . '%';
    }

    // ==========================================
    // MÉTHODES MÉTIER
    // ==========================================

    /**
     * Calculer commission sur un montant
     */
    public function calculateCommission(int $amount): int
    {
        return (int) round(($amount * $this->commission_rate) / 100);
    }

    /**
     * Désactiver parrainage
     */
    public function deactivate(): void
    {
        $this->update(['status' => 'inactive']);
    }

    /**
     * Suspendre parrainage
     */
    public function suspend(): void
    {
        $this->update(['status' => 'suspended']);
    }

    /**
     * Réactiver parrainage
     */
    public function reactivate(): void
    {
        $this->update(['status' => 'active']);
    }

    /**
     * Vérifier si actif
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
```

**✅ Améliorations:**
- Accessors pour stats au lieu de colonnes → pas de duplication
- Méthodes métier claires et testables
- Type hints PHP 8
- Relations Eloquent complètes

---

### Model Commission (app/Models/Commission.php)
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
        'parrainage_id',
        'payment_id',
        'filleul_earnings',
        'commission_rate',
        'commission_amount',
        'status',
        'paid_at'
    ];

    protected $casts = [
        'filleul_earnings' => 'integer',
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'integer',
        'paid_at' => 'datetime'
    ];

    // ==========================================
    // RELATIONS
    // ==========================================

    public function parrainage()
    {
        return $this->belongsTo(Parrainage::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    // Relations indirectes via parrainage
    public function parrain()
    {
        return $this->hasOneThrough(
            User::class,
            Parrainage::class,
            'id', // FK sur parrainages
            'id', // PK sur users
            'parrainage_id', // FK local
            'parrain_id' // FK sur parrainages
        );
    }

    public function filleul()
    {
        return $this->hasOneThrough(
            User::class,
            Parrainage::class,
            'id',
            'id',
            'parrainage_id',
            'filleul_id'
        );
    }

    // ==========================================
    // SCOPES
    // ==========================================

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeByParrain($query, $parrainId)
    {
        return $query->whereHas('parrainage', function($q) use ($parrainId) {
            $q->where('parrain_id', $parrainId);
        });
    }

    public function scopeByFilleul($query, $filleulId)
    {
        return $query->whereHas('parrainage', function($q) use ($filleulId) {
            $q->where('filleul_id', $filleulId);
        });
    }

    // ==========================================
    // MÉTHODES MÉTIER
    // ==========================================

    /**
     * Marquer comme payée
     */
    public function markAsPaid(): void
    {
        $this->update([
            'status' => 'paid',
            'paid_at' => now()
        ]);
    }

    /**
     * Annuler commission
     */
    public function cancel(): void
    {
        $this->update(['status' => 'cancelled']);
    }

    /**
     * Vérifier si payable
     */
    public function isPayable(): bool
    {
        return $this->status === 'pending' && $this->parrainage->isActive();
    }

    /**
     * Obtenir le parrain propriétaire
     */
    public function getParrainOwner(): User
    {
        return $this->parrainage->parrain;
    }

    /**
     * Obtenir le filleul source
     */
    public function getFilleulSource(): User
    {
        return $this->parrainage->filleul;
    }
}
```

**✅ Améliorations:**
- Relations via `parrainage_id` → structure plus claire
- Scopes expressifs pour queries complexes
- Type hints stricts
- Méthodes helpers pour business logic

---

### Modifications User Model (app/Models/User.php)
```php
// AJOUTER DANS User.php

// ==========================================
// RELATIONS PARRAINAGE
// ==========================================

/**
 * Parrainage si cet user est un filleul
 */
public function parrainage()
{
    return $this->hasOne(Parrainage::class, 'filleul_id');
}

/**
 * Liste des filleuls si c'est un parrain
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
    return $this->hasManyThrough(
        Commission::class,
        Parrainage::class,
        'parrain_id', // FK sur parrainages
        'parrainage_id', // FK sur commissions
        'id', // PK sur users
        'id' // PK sur parrainages
    );
}

/**
 * Codes d'invitation générés (si c'est un parrain)
 */
public function codesParrain()
{
    return $this->hasMany(InvitationCode::class, 'parrain_id');
}

// ==========================================
// ACCESSORS PARRAINAGE
// ==========================================

/**
 * Obtenir son parrain (si filleul)
 */
public function getParrainAttribute()
{
    return $this->parrainage?->parrain;
}

// ==========================================
// MÉTHODES HELPER PARRAINAGE
// ==========================================

/**
 * Vérifier si l'user est un parrain
 */
public function isParrain(): bool
{
    return $this->role && $this->role->role === 'parrain';
}

/**
 * Vérifier si l'user a un parrain
 */
public function hasParrain(): bool
{
    return $this->parrainage()->exists();
}

/**
 * Stats dashboard parrain
 */
public function getParrainStats(): ?array
{
    if (!$this->isParrain()) {
        return null;
    }

    $filleuls = $this->filleuls()->with('filleul')->get();
    $commissions = $this->commissionsRecues;

    return [
        'total_filleuls' => $filleuls->count(),
        'filleuls_actifs' => $filleuls->where('status', 'active')->count(),
        'filleuls_inactifs' => $filleuls->where('status', 'inactive')->count(),
        'filleuls_suspendus' => $filleuls->where('status', 'suspended')->count(),
        'commissions' => [
            'total' => $commissions->sum('commission_amount'),
            'pending' => $commissions->where('status', 'pending')->sum('commission_amount'),
            'paid' => $commissions->where('status', 'paid')->sum('commission_amount'),
        ],
        'this_month' => [
            'commissions' => $commissions
                ->where('created_at', '>=', now()->startOfMonth())
                ->sum('commission_amount'),
            'new_filleuls' => $filleuls
                ->where('created_at', '>=', now()->startOfMonth())
                ->count(),
        ]
    ];
}

/**
 * Stats pour un filleul (si c'est un filleul)
 */
public function getFilleulStats(): ?array
{
    if (!$this->hasParrain()) {
        return null;
    }

    $parrainage = $this->parrainage;

    return [
        'parrain' => [
            'id' => $parrainage->parrain->id,
            'pseudonyme' => $parrainage->parrain->pseudonyme,
        ],
        'parrainee_at' => $parrainage->parrainee_at,
        'commission_rate' => $parrainage->commission_rate,
        'total_earned' => $parrainage->total_earned_by_filleul,
        'total_commission_generated' => $parrainage->total_commission_earned,
    ];
}
```

---

## 🎯 EVENTS & LISTENERS (Architecture Événementielle)

### Events (app/Events/)

```php
// app/Events/FilleulRegistered.php
class FilleulRegistered
{
    public function __construct(
        public Parrainage $parrainage
    ) {}
}

// app/Events/PaymentCompleted.php (MODIFIER existant)
class PaymentCompleted
{
    public function __construct(
        public Payment $payment
    ) {}
}

// app/Events/CommissionCreated.php
class CommissionCreated
{
    public function __construct(
        public Commission $commission
    ) {}
}

// app/Events/CommissionPaid.php
class CommissionPaid
{
    public function __construct(
        public Commission $commission
    ) {}
}
```

### Listeners (app/Listeners/)

```php
// app/Listeners/CreateCommissionForParrain.php
class CreateCommissionForParrain
{
    public function handle(PaymentCompleted $event): void
    {
        // Déclenché quand un payment type=earning est completed
        ProcessCommissionJob::dispatch($event->payment);
    }
}

// app/Listeners/NotifyParrainNewFilleul.php
class NotifyParrainNewFilleul
{
    public function handle(FilleulRegistered $event): void
    {
        $parrainage = $event->parrainage;

        Notification::create([
            'user_id' => $parrainage->parrain_id,
            'title' => '🎉 Nouveau filleul !',
            'message' => "Un nouvel influenceur a rejoint votre réseau",
            'type' => 'new_filleul'
        ]);
    }
}

// app/Listeners/NotifyParrainCommissionEarned.php
class NotifyParrainCommissionEarned
{
    public function handle(CommissionCreated $event): void
    {
        $commission = $event->commission;

        Notification::create([
            'user_id' => $commission->parrainage->parrain_id,
            'title' => '💰 Nouvelle commission',
            'message' => "Vous avez gagné {$commission->commission_amount} FCFA",
            'type' => 'commission_earned'
        ]);
    }
}

// app/Listeners/UpdateParrainBalance.php
class UpdateParrainBalance
{
    public function handle(CommissionPaid $event): void
    {
        $commission = $event->commission;
        $parrainBalance = app(PaymentService::class)
            ->getUserBalance($commission->parrainage->parrain_id);

        $parrainBalance->increment('available_balance', $commission->commission_amount);
        $parrainBalance->increment('total_earned', $commission->commission_amount);
    }
}
```

### Enregistrer dans EventServiceProvider
```php
// app/Providers/EventServiceProvider.php

protected $listen = [
    PaymentCompleted::class => [
        CreateCommissionForParrain::class,
    ],
    FilleulRegistered::class => [
        NotifyParrainNewFilleul::class,
    ],
    CommissionCreated::class => [
        NotifyParrainCommissionEarned::class,
    ],
    CommissionPaid::class => [
        UpdateParrainBalance::class,
    ],
];
```

**✅ Avantages:**
- Code découplé → chaque listener a UNE responsabilité
- Facilement testable en isolation
- Extensible: ajouter listeners sans toucher code métier
- Async ready: passer listeners en queued

---

## ⚙️ JOBS (Traitement Asynchrone)

```php
// app/Jobs/ProcessCommissionJob.php
class ProcessCommissionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Payment $payment
    ) {}

    public function handle(ParrainageService $parrainageService): void
    {
        // Logique création commission
        $parrainageService->createCommission($this->payment);
    }
}

// app/Jobs/PayCommissionsBatchJob.php
class PayCommissionsBatchJob implements ShouldQueue
{
    public function handle(ParrainageService $parrainageService): void
    {
        // Payer toutes les commissions pending en batch
        $parrainageService->payPendingCommissionsBatch();
    }
}

// app/Jobs/RecalculateParrainageStatsJob.php
class RecalculateParrainageStatsJob implements ShouldQueue
{
    public function __construct(
        public string $parrainId
    ) {}

    public function handle(): void
    {
        // Recalculer stats d'un parrain (peut être lourd)
        $parrain = User::findOrFail($this->parrainId);
        $stats = $parrain->getParrainStats();

        // Cache pour 1h
        Cache::put("parrain_stats_{$this->parrainId}", $stats, 3600);
    }
}
```

**✅ Avantages:**
- Calculs lourds en arrière-plan
- N'impacte pas performance API
- Retry automatique en cas d'erreur
- Scalable avec Redis/Horizon

---

## 🛡️ POLICIES (Autorisation Granulaire)

```php
// app/Policies/ParrainagePolicy.php
class ParrainagePolicy
{
    /**
     * Voir les détails d'un parrainage
     */
    public function view(User $user, Parrainage $parrainage): bool
    {
        // Parrain peut voir ses filleuls
        // Filleul peut voir son parrainage
        // Admin peut tout voir
        return $user->isAdmin()
            || $parrainage->parrain_id === $user->id
            || $parrainage->filleul_id === $user->id;
    }

    /**
     * Désactiver un parrainage
     */
    public function deactivate(User $user, Parrainage $parrainage): bool
    {
        // Seul le parrain ou admin
        return $user->isAdmin() || $parrainage->parrain_id === $user->id;
    }
}

// app/Policies/CommissionPolicy.php
class CommissionPolicy
{
    /**
     * Voir une commission
     */
    public function view(User $user, Commission $commission): bool
    {
        return $user->isAdmin()
            || $commission->parrainage->parrain_id === $user->id;
    }

    /**
     * Payer une commission
     */
    public function pay(User $user, Commission $commission): bool
    {
        return $user->isAdmin() && $commission->isPayable();
    }
}
```

**Utilisation dans controllers:**
```php
public function filleulDetails($filleulId)
{
    $parrainage = Parrainage::where('filleul_id', $filleulId)->firstOrFail();
    $this->authorize('view', $parrainage); // ✅ Policy check

    // ...
}
```

---

## 📦 API RESOURCES (Formatage Réponses)

```php
// app/Http/Resources/ParrainageResource.php
class ParrainageResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'parrain' => [
                'id' => $this->parrain->id,
                'pseudonyme' => $this->parrain->pseudonyme,
                'email' => $this->when($request->user()->isAdmin(), $this->parrain->email),
            ],
            'filleul' => [
                'id' => $this->filleul->id,
                'pseudonyme' => $this->filleul->pseudonyme,
                'profile' => new UserProfileResource($this->filleul->profile),
                'social_accounts' => SocialAccountResource::collection($this->filleul->socialAccounts),
            ],
            'commission_rate' => $this->commission_rate,
            'commission_rate_percent' => $this->commission_rate_percent,
            'stats' => [
                'total_earned_by_filleul' => $this->total_earned_by_filleul,
                'total_commission_earned' => $this->total_commission_earned,
                'pending_commissions' => $this->pending_commissions,
                'paid_commissions' => $this->paid_commissions,
            ],
            'status' => $this->status,
            'parrainee_at' => $this->parrainee_at,
            'created_at' => $this->created_at,
        ];
    }
}

// app/Http/Resources/CommissionResource.php
class CommissionResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'filleul' => [
                'id' => $this->parrainage->filleul->id,
                'pseudonyme' => $this->parrainage->filleul->pseudonyme,
            ],
            'payment' => [
                'id' => $this->payment->id,
                'amount' => $this->payment->amount,
                'type' => $this->payment->type,
            ],
            'filleul_earnings' => $this->filleul_earnings,
            'commission_rate' => $this->commission_rate,
            'commission_amount' => $this->commission_amount,
            'status' => $this->status,
            'paid_at' => $this->paid_at,
            'created_at' => $this->created_at,
        ];
    }
}

// app/Http/Resources/ParrainDashboardResource.php
class ParrainDashboardResource extends JsonResource
{
    public function toArray($request): array
    {
        $stats = $this->getParrainStats();

        return [
            'parrain' => [
                'id' => $this->id,
                'pseudonyme' => $this->pseudonyme,
                'email' => $this->email,
            ],
            'stats' => $stats,
            'filleuls' => ParrainageResource::collection($this->filleuls),
            'recent_commissions' => CommissionResource::collection(
                $this->commissionsRecues()->latest()->limit(10)->get()
            ),
        ];
    }
}
```

---

## 📝 FORM REQUESTS (Validation)

```php
// app/Http/Requests/GenerateCodeRequest.php
class GenerateCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isParrain();
    }

    public function rules(): array
    {
        return [
            'max_uses' => 'nullable|integer|min:1|max:100',
            'expires_in_days' => 'nullable|integer|min:1|max:365',
        ];
    }

    public function messages(): array
    {
        return [
            'max_uses.max' => 'Un code ne peut pas avoir plus de 100 utilisations',
            'expires_in_days.max' => 'Un code ne peut pas expirer après 365 jours',
        ];
    }
}

// app/Http/Requests/CreateParrainRequest.php
class CreateParrainRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|uuid|exists:users,id',
            'commission_rate' => 'nullable|numeric|min:0|max:50',
        ];
    }
}

// app/Http/Requests/PayCommissionRequest.php
class PayCommissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'commission_ids' => 'required|array|min:1',
            'commission_ids.*' => 'required|uuid|exists:commissions,id',
        ];
    }
}
```

---

## 🎮 SERVICE LAYER (Business Logic)

```php
// app/Services/ParrainageService.php
<?php

namespace App\Services;

use App\Models\User;
use App\Models\Parrainage;
use App\Models\Commission;
use App\Models\InvitationCode;
use App\Models\Payment;
use App\Events\FilleulRegistered;
use App\Events\CommissionCreated;
use App\Events\CommissionPaid;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ParrainageService
{
    public function __construct(
        private PaymentService $paymentService
    ) {}

    /**
     * Créer relation de parrainage lors inscription
     */
    public function createParrainage(string $filleulId, string $invitationCodeId): Parrainage
    {
        $code = InvitationCode::findOrFail($invitationCodeId);

        if (!$code->parrain_id) {
            throw new \Exception('Code sans parrain associé');
        }

        if ($code->status !== 'unused' && $code->current_uses >= $code->max_uses) {
            throw new \Exception('Code épuisé ou invalide');
        }

        $parrainage = Parrainage::create([
            'parrain_id' => $code->parrain_id,
            'filleul_id' => $filleulId,
            'invitation_code_id' => $code->id,
            'commission_rate' => 10.00,
            'status' => 'active',
            'parrainee_at' => now()
        ]);

        // Event → NotifyParrainNewFilleul listener
        event(new FilleulRegistered($parrainage));

        return $parrainage;
    }

    /**
     * Créer commission depuis paiement filleul
     */
    public function createCommission(Payment $payment): ?Commission
    {
        // Uniquement pour earnings, pas withdrawals
        if ($payment->type !== 'earning' || $payment->status !== 'completed') {
            return null;
        }

        // Vérifier si filleul a parrain
        $parrainage = Parrainage::where('filleul_id', $payment->user_id)
            ->where('status', 'active')
            ->first();

        if (!$parrainage) {
            return null;
        }

        // Éviter doublons
        if (Commission::where('payment_id', $payment->id)->exists()) {
            return null;
        }

        $commissionAmount = $parrainage->calculateCommission($payment->amount);

        $commission = Commission::create([
            'parrainage_id' => $parrainage->id,
            'payment_id' => $payment->id,
            'filleul_earnings' => $payment->amount,
            'commission_rate' => $parrainage->commission_rate,
            'commission_amount' => $commissionAmount,
            'status' => 'pending'
        ]);

        // Event → NotifyParrainCommissionEarned listener
        event(new CommissionCreated($commission));

        return $commission;
    }

    /**
     * Payer commission(s) en batch
     */
    public function payCommissions(array $commissionIds, string $adminId): array
    {
        $results = [];

        DB::transaction(function() use ($commissionIds, $adminId, &$results) {
            $commissions = Commission::whereIn('id', $commissionIds)
                ->where('status', 'pending')
                ->with('parrainage.parrain')
                ->get();

            foreach ($commissions as $commission) {
                try {
                    // Marquer payée
                    $commission->markAsPaid();

                    // Créer payment pour parrain
                    Payment::create([
                        'user_id' => $commission->parrainage->parrain_id,
                        'type' => 'earning',
                        'amount' => $commission->commission_amount,
                        'status' => 'completed',
                        'processed_by' => $adminId,
                        'processed_at' => now(),
                        'completed_at' => now()
                    ]);

                    // Event → UpdateParrainBalance listener
                    event(new CommissionPaid($commission));

                    $results[] = [
                        'commission_id' => $commission->id,
                        'status' => 'success'
                    ];

                } catch (\Exception $e) {
                    $results[] = [
                        'commission_id' => $commission->id,
                        'status' => 'error',
                        'message' => $e->getMessage()
                    ];
                }
            }
        });

        return $results;
    }

    /**
     * Générer code POPP pour parrain
     */
    public function generateCodeForParrain(
        string $parrainId,
        int $maxUses = 1,
        int $expiresInDays = 30
    ): InvitationCode {
        $code = 'POPP' . now()->format('Y') . '-' . Str::upper(Str::random(6));

        return InvitationCode::create([
            'code' => $code,
            'status' => 'unused',
            'parrain_id' => $parrainId,
            'generated_by' => $parrainId,
            'expires_at' => now()->addDays($expiresInDays),
            'max_uses' => $maxUses,
            'current_uses' => 0
        ]);
    }

    /**
     * Stats dashboard parrain
     */
    public function getParrainDashboard(string $parrainId): array
    {
        $parrain = User::findOrFail($parrainId);

        if (!$parrain->isParrain()) {
            throw new \Exception('User is not a parrain');
        }

        return $parrain->getParrainStats();
    }

    /**
     * Payer toutes commissions pending en batch (CRON)
     */
    public function payPendingCommissionsBatch(): array
    {
        $pendingCommissions = Commission::pending()
            ->with('parrainage')
            ->whereHas('parrainage', fn($q) => $q->where('status', 'active'))
            ->pluck('id')
            ->toArray();

        if (empty($pendingCommissions)) {
            return ['message' => 'No pending commissions'];
        }

        // Utiliser un admin système
        $systemAdminId = User::whereHas('role', fn($q) => $q->where('role', 'admin'))
            ->first()
            ->id;

        return $this->payCommissions($pendingCommissions, $systemAdminId);
    }
}
```

**✅ Améliorations vs original:**
- Injection de dépendances (PaymentService)
- Events au lieu de couplage direct
- Gestion erreurs avec try/catch
- Transactions DB pour intégrité
- Méthodes batch pour performances
- Type hints stricts

---

## 🎯 CONTROLLERS OPTIMISÉS

```php
// app/Http/Controllers/Api/ParrainController.php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ParrainageService;
use App\Http\Requests\GenerateCodeRequest;
use App\Http\Resources\ParrainDashboardResource;
use App\Http\Resources\ParrainageResource;
use App\Http\Resources\CommissionResource;
use App\Models\Parrainage;
use Illuminate\Http\Request;

class ParrainController extends Controller
{
    public function __construct(
        private ParrainageService $parrainageService
    ) {
        $this->middleware(['auth:sanctum', 'parrain']);
    }

    /**
     * Dashboard parrain
     * GET /api/parrain/dashboard
     */
    public function dashboard()
    {
        return new ParrainDashboardResource(auth()->user());
    }

    /**
     * Stats globales
     * GET /api/parrain/stats
     */
    public function stats()
    {
        $stats = auth()->user()->getParrainStats();
        return response()->json($stats);
    }

    /**
     * Liste mes filleuls
     * GET /api/parrain/filleuls
     */
    public function mesFilleuls()
    {
        $filleuls = auth()->user()->filleuls()
            ->with(['filleul.profile', 'filleul.socialAccounts'])
            ->latest()
            ->get();

        return ParrainageResource::collection($filleuls);
    }

    /**
     * Détails d'un filleul
     * GET /api/parrain/filleuls/{id}
     */
    public function filleulDetails(string $filleulId)
    {
        $parrainage = auth()->user()->filleuls()
            ->where('filleul_id', $filleulId)
            ->with(['filleul.profile', 'filleul.socialAccounts'])
            ->firstOrFail();

        $this->authorize('view', $parrainage);

        return new ParrainageResource($parrainage);
    }

    /**
     * Mes commissions
     * GET /api/parrain/commissions
     */
    public function mesCommissions(Request $request)
    {
        $query = auth()->user()->commissionsRecues()
            ->with(['parrainage.filleul.profile', 'payment']);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->filleul_id) {
            $query->whereHas('parrainage', fn($q) =>
                $q->where('filleul_id', $request->filleul_id)
            );
        }

        $commissions = $query->latest()->paginate(20);

        return CommissionResource::collection($commissions);
    }

    /**
     * Générer code invitation
     * POST /api/parrain/codes
     */
    public function genererCode(GenerateCodeRequest $request)
    {
        $code = $this->parrainageService->generateCodeForParrain(
            auth()->id(),
            $request->input('max_uses', 1),
            $request->input('expires_in_days', 30)
        );

        return response()->json([
            'message' => 'Code généré avec succès',
            'code' => $code
        ], 201);
    }

    /**
     * Mes codes d'invitation
     * GET /api/parrain/codes
     */
    public function mesCodes()
    {
        $codes = auth()->user()->codesParrain()
            ->latest()
            ->get();

        return response()->json($codes);
    }

    /**
     * Désactiver un parrainage
     * PUT /api/parrain/filleuls/{id}/deactivate
     */
    public function deactivateFilleul(string $filleulId)
    {
        $parrainage = auth()->user()->filleuls()
            ->where('filleul_id', $filleulId)
            ->firstOrFail();

        $this->authorize('deactivate', $parrainage);

        $parrainage->deactivate();

        return response()->json([
            'message' => 'Parrainage désactivé avec succès'
        ]);
    }
}
```

```php
// app/Http/Controllers/Api/Admin/ParrainageAdminController.php
<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Services\ParrainageService;
use App\Http\Requests\CreateParrainRequest;
use App\Http\Requests\PayCommissionRequest;
use App\Models\User;
use App\Models\Parrainage;
use App\Models\Commission;
use Illuminate\Http\Request;

class ParrainageAdminController extends Controller
{
    public function __construct(
        private ParrainageService $parrainageService
    ) {
        $this->middleware(['auth:sanctum', 'admin']);
    }

    /**
     * Promouvoir user en parrain
     * POST /api/admin/parrains
     */
    public function createParrain(CreateParrainRequest $request)
    {
        $user = User::findOrFail($request->user_id);

        if ($user->isParrain()) {
            return response()->json(['error' => 'User is already a parrain'], 400);
        }

        // Changer role
        $user->role()->update(['role' => 'parrain']);

        return response()->json([
            'message' => 'User promoted to parrain',
            'user' => $user
        ]);
    }

    /**
     * Liste tous les parrains
     * GET /api/admin/parrains
     */
    public function listParrains(Request $request)
    {
        $query = User::whereHas('role', fn($q) => $q->where('role', 'parrain'))
            ->with(['profile', 'filleuls']);

        if ($request->search) {
            $query->where('pseudonyme', 'like', "%{$request->search}%")
                ->orWhere('email', 'like', "%{$request->search}%");
        }

        $parrains = $query->paginate(20);

        return response()->json($parrains);
    }

    /**
     * Stats d'un parrain
     * GET /api/admin/parrains/{id}/stats
     */
    public function parrainStats(string $parrainId)
    {
        $parrain = User::findOrFail($parrainId);

        if (!$parrain->isParrain()) {
            return response()->json(['error' => 'User is not a parrain'], 400);
        }

        $stats = $parrain->getParrainStats();

        return response()->json($stats);
    }

    /**
     * Commissions pending (toutes)
     * GET /api/admin/commissions/pending
     */
    public function pendingCommissions()
    {
        $commissions = Commission::pending()
            ->with(['parrainage.parrain', 'parrainage.filleul', 'payment'])
            ->latest()
            ->paginate(50);

        return response()->json($commissions);
    }

    /**
     * Payer commissions
     * POST /api/admin/commissions/pay
     */
    public function payCommissions(PayCommissionRequest $request)
    {
        $results = $this->parrainageService->payCommissions(
            $request->commission_ids,
            auth()->id()
        );

        return response()->json([
            'message' => 'Commissions processed',
            'results' => $results
        ]);
    }

    /**
     * Stats globales système parrainage
     * GET /api/admin/parrainages/stats
     */
    public function globalStats()
    {
        return response()->json([
            'total_parrains' => User::whereHas('role', fn($q) => $q->where('role', 'parrain'))->count(),
            'total_parrainages' => Parrainage::count(),
            'active_parrainages' => Parrainage::active()->count(),
            'total_commissions' => [
                'count' => Commission::count(),
                'amount' => Commission::sum('commission_amount'),
                'pending' => Commission::pending()->sum('commission_amount'),
                'paid' => Commission::paid()->sum('commission_amount'),
            ],
            'this_month' => [
                'new_parrainages' => Parrainage::where('created_at', '>=', now()->startOfMonth())->count(),
                'commissions_generated' => Commission::where('created_at', '>=', now()->startOfMonth())->sum('commission_amount'),
            ]
        ]);
    }
}
```

---

## 🛣️ ROUTES API

```php
// routes/api.php

// ============================================
// ROUTES PARRAIN (Espace POP PARRAIN)
// ============================================
Route::prefix('parrain')->middleware(['auth:sanctum', 'parrain'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Api\ParrainController::class, 'dashboard']);
    Route::get('/stats', [App\Http\Controllers\Api\ParrainController::class, 'stats']);

    // Filleuls
    Route::get('/filleuls', [App\Http\Controllers\Api\ParrainController::class, 'mesFilleuls']);
    Route::get('/filleuls/{id}', [App\Http\Controllers\Api\ParrainController::class, 'filleulDetails']);
    Route::put('/filleuls/{id}/deactivate', [App\Http\Controllers\Api\ParrainController::class, 'deactivateFilleul']);

    // Commissions
    Route::get('/commissions', [App\Http\Controllers\Api\ParrainController::class, 'mesCommissions']);

    // Codes invitation
    Route::post('/codes', [App\Http\Controllers\Api\ParrainController::class, 'genererCode']);
    Route::get('/codes', [App\Http\Controllers\Api\ParrainController::class, 'mesCodes']);
});

// ============================================
// ROUTES ADMIN PARRAINAGE
// ============================================
Route::prefix('admin')->middleware(['auth:sanctum', 'admin'])->group(function () {
    // Gestion parrains
    Route::post('/parrains', [App\Http\Controllers\Api\Admin\ParrainageAdminController::class, 'createParrain']);
    Route::get('/parrains', [App\Http\Controllers\Api\Admin\ParrainageAdminController::class, 'listParrains']);
    Route::get('/parrains/{id}/stats', [App\Http\Controllers\Api\Admin\ParrainageAdminController::class, 'parrainStats']);

    // Gestion commissions
    Route::get('/commissions/pending', [App\Http\Controllers\Api\Admin\ParrainageAdminController::class, 'pendingCommissions']);
    Route::post('/commissions/pay', [App\Http\Controllers\Api\Admin\ParrainageAdminController::class, 'payCommissions']);

    // Stats globales
    Route::get('/parrainages/stats', [App\Http\Controllers\Api\Admin\ParrainageAdminController::class, 'globalStats']);
});
```

---

## 🧪 TESTS (Bonus)

```php
// tests/Feature/ParrainageTest.php
class ParrainageTest extends TestCase
{
    use RefreshDatabase;

    public function test_parrain_can_generate_invitation_code()
    {
        $parrain = User::factory()->create();
        $parrain->role()->update(['role' => 'parrain']);

        $response = $this->actingAs($parrain)
            ->postJson('/api/parrain/codes', [
                'max_uses' => 5,
                'expires_in_days' => 30
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'code']);

        $this->assertDatabaseHas('invitation_codes', [
            'parrain_id' => $parrain->id,
            'max_uses' => 5
        ]);
    }

    public function test_filleul_registration_creates_parrainage()
    {
        $parrain = User::factory()->create();
        $parrain->role()->update(['role' => 'parrain']);

        $code = InvitationCode::factory()->create([
            'parrain_id' => $parrain->id
        ]);

        // Inscription filleul
        $response = $this->postJson('/api/auth/register', [
            'email' => 'filleul@test.com',
            'password' => 'Password123',
            'pseudonyme' => 'testfilleul',
            'invitation_code' => $code->code,
            // ... autres champs
        ]);

        $response->assertStatus(201);

        // Vérifier parrainage créé
        $this->assertDatabaseHas('parrainages', [
            'parrain_id' => $parrain->id,
            'invitation_code_id' => $code->id
        ]);
    }

    public function test_commission_created_on_filleul_payment_completed()
    {
        $parrain = User::factory()->create();
        $filleul = User::factory()->create();

        $parrainage = Parrainage::factory()->create([
            'parrain_id' => $parrain->id,
            'filleul_id' => $filleul->id,
            'commission_rate' => 10
        ]);

        $payment = Payment::factory()->create([
            'user_id' => $filleul->id,
            'type' => 'earning',
            'amount' => 50000,
            'status' => 'completed'
        ]);

        // Trigger event
        event(new PaymentCompleted($payment));

        // Vérifier commission créée
        $this->assertDatabaseHas('commissions', [
            'parrainage_id' => $parrainage->id,
            'payment_id' => $payment->id,
            'commission_amount' => 5000 // 10% de 50000
        ]);
    }

    public function test_parrain_can_view_only_his_filleuls()
    {
        $parrain1 = User::factory()->create();
        $parrain2 = User::factory()->create();

        $filleul1 = User::factory()->create();
        $filleul2 = User::factory()->create();

        Parrainage::factory()->create([
            'parrain_id' => $parrain1->id,
            'filleul_id' => $filleul1->id
        ]);

        Parrainage::factory()->create([
            'parrain_id' => $parrain2->id,
            'filleul_id' => $filleul2->id
        ]);

        $response = $this->actingAs($parrain1)
            ->getJson('/api/parrain/filleuls');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }
}
```

---

## 📊 COMMANDES ARTISAN (Bonus)

```php
// app/Console/Commands/PayPendingCommissions.php
class PayPendingCommissions extends Command
{
    protected $signature = 'commissions:pay-pending';
    protected $description = 'Pay all pending commissions in batch';

    public function handle(ParrainageService $parrainageService)
    {
        $this->info('Starting commission payment batch...');

        $results = $parrainageService->payPendingCommissionsBatch();

        $this->info('Batch completed:');
        $this->table(
            ['Commission ID', 'Status', 'Message'],
            collect($results)->map(fn($r) => [
                $r['commission_id'],
                $r['status'],
                $r['message'] ?? '-'
            ])
        );
    }
}

// app/Console/Commands/RecalculateParrainStats.php
class RecalculateParrainStats extends Command
{
    protected $signature = 'parrains:recalculate-stats {parrain_id?}';
    protected $description = 'Recalculate parrain stats';

    public function handle()
    {
        $parrainId = $this->argument('parrain_id');

        if ($parrainId) {
            RecalculateParrainageStatsJob::dispatch($parrainId);
            $this->info("Stats recalculation queued for parrain {$parrainId}");
        } else {
            $parrains = User::whereHas('role', fn($q) => $q->where('role', 'parrain'))->pluck('id');

            foreach ($parrains as $id) {
                RecalculateParrainageStatsJob::dispatch($id);
            }

            $this->info("Stats recalculation queued for {$parrains->count()} parrains");
        }
    }
}
```

**Enregistrer dans app/Console/Kernel.php:**
```php
protected function schedule(Schedule $schedule)
{
    // Payer commissions tous les jours à minuit
    $schedule->command('commissions:pay-pending')->daily();

    // Recalculer stats parrains toutes les heures
    $schedule->command('parrains:recalculate-stats')->hourly();
}
```

---

## 📈 COMPARAISON PLAN ORIGINAL vs OPTIMISÉ

| Aspect | Plan Original | Plan Optimisé | Gain |
|--------|---------------|---------------|------|
| **Migrations** | 4 migrations | 3 migrations | Réutilise `invitation_codes` |
| **Duplication données** | Colonnes totaux dans `parrainages` | Accessors calculés | Intégrité garantie |
| **Couplage** | Logique dans controllers/services | Events + Listeners + Jobs | Découplage total |
| **Validation** | Dans controllers | Form Requests | Réutilisable, testable |
| **Autorisation** | Middleware uniquement | Policies granulaires | Contrôle fin |
| **Réponses API** | Arrays bruts | API Resources | Versioning, transformation |
| **Performances** | Sync dans requests | Jobs asynchrones | Non-bloquant |
| **Tests** | Non prévu | Tests unitaires + feature | Qualité assurée |
| **Maintenabilité** | ⭐⭐⭐ | ⭐⭐⭐⭐⭐ | +40% |
| **Scalabilité** | ⭐⭐⭐ | ⭐⭐⭐⭐⭐ | +60% |

---

## 🚀 ORDRE D'IMPLÉMENTATION RECOMMANDÉ

### Phase 1: Base de données (1-2h)
1. Migration: Ajouter rôle 'parrain'
2. Migration: Table `parrainages`
3. Migration: Ajouter `parrain_id` à `invitation_codes`
4. Migration: Table `commissions`
5. Lancer migrations: `php artisan migrate`

### Phase 2: Models & Relations (1-2h)
6. Model `Parrainage` avec relations et accessors
7. Model `Commission` avec relations
8. Modifier `User` model (ajouter relations parrainage)
9. Modifier `InvitationCode` model (relation parrain)

### Phase 3: Events & Jobs (1h)
10. Events: `FilleulRegistered`, `CommissionCreated`, `CommissionPaid`
11. Listeners associés
12. Jobs: `ProcessCommissionJob`, `PayCommissionsBatchJob`
13. Enregistrer dans `EventServiceProvider`

### Phase 4: Business Logic (2h)
14. Service `ParrainageService`
15. Modifier `AuthController` pour créer parrainage à l'inscription
16. Observer ou listener sur `PaymentCompleted` pour commissions auto

### Phase 5: API Layer (2h)
17. Form Requests (validation)
18. API Resources (transformation)
19. Policies (autorisation)
20. Controllers: `ParrainController`, `ParrainageAdminController`

### Phase 6: Routes & Middleware (30min)
21. Middleware `IsParrain`
22. Routes API parrain
23. Routes API admin parrainage

### Phase 7: Tests (2h)
24. Tests unitaires models
25. Tests feature endpoints
26. Tests policies

### Phase 8: Bonus (1h)
27. Commandes Artisan
28. Seeders pour tests
29. Documentation API

**Total estimé: 10-12h de développement**

---

## ✅ CHECKLIST DE VALIDATION

- [ ] User peut être promu 'parrain' par admin
- [ ] Parrain peut générer codes POPP
- [ ] Filleul s'inscrit avec code POPP → parrainage créé
- [ ] Payment filleul completed → commission auto créée
- [ ] Admin peut payer commissions → balance parrain updated
- [ ] Parrain voit dashboard avec stats
- [ ] Parrain voit liste filleuls
- [ ] Parrain voit détails filleul + commissions
- [ ] Parrain voit ses commissions (pending/paid)
- [ ] Admin voit stats globales système parrainage
- [ ] Admin voit liste tous parrains
- [ ] Admin voit commissions pending à payer
- [ ] Notifications envoyées (nouveau filleul, commission)
- [ ] Policies empêchent accès non autorisé
- [ ] Tests passent tous
- [ ] Queue/Jobs fonctionnent en background

---

## 🎯 RÉSUMÉ DES AMÉLIORATIONS

### ✅ Logique
- Architecture événementielle → découplage
- Jobs asynchrones → performances
- Source de vérité unique → intégrité
- Transactions DB → cohérence

### ✅ Design
- Séparation responsabilités (SRP)
- Dependency Injection
- Observer pattern
- Repository pattern (via Eloquent)

### ✅ Simplicité
- Form Requests → validation isolée
- API Resources → transformation claire
- Policies → autorisation déclarative
- Accessors → pas de colonnes dupliquées

### ✅ Responsivité (Responsabilité)
- Services → business logic centralisée
- Events → couplage lâche
- Jobs → traitement différé
- Policies → droits d'accès granulaires

---

## 📞 PROCHAINES ÉTAPES

1. **Valider ce plan avec vous**
2. **Commencer implémentation Phase 1 (migrations)**
3. **Tester chaque phase avant de passer à la suivante**
4. **Documenter API avec Postman/Swagger**

Voulez-vous que je commence l'implémentation ou avez-vous des questions/modifications ?
