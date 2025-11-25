<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
    use HasFactory, Notifiable, HasApiTokens, HasUuids, TwoFactorAuthenticatable;

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The data type of the auto-incrementing ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'email',
        'telephone',
        'pseudonyme',
        'password',
        'status',
        'email_verified',
        'email_verified_at',
        'profile_completed',
        'invitation_code',
        'last_login_at',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified' => 'boolean',
            'profile_completed' => 'boolean',
            'last_login_at' => 'datetime',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function hasEnabledTwoFactorAuthentication(): bool
    {
        return !empty($this->two_factor_secret) && !is_null($this->two_factor_confirmed_at);
    }

    public function hasVerifiedEmail(): bool
    {
        return !is_null($this->email_verified_at);
    }

    public function markEmailAsVerified(): bool
    {
        return $this->forceFill([
            'email_verified_at' => $this->freshTimestamp(),
            'email_verified' => true,
        ])->save();
    }

    public function getEmailForVerification(): string
    {
        return $this->email;
    }

    /**
     * Get the user's profile.
     */
    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class);
    }

    /**
     * Get the user's social accounts.
     */
    public function socialAccounts(): HasMany
    {
        return $this->hasMany(SocialAccount::class);
    }

    /**
     * Get the invitation code used by this user.
     */
    public function usedInvitation(): HasOne
    {
        return $this->hasOne(InvitationCode::class, 'used_by');
    }

    /**
     * Get the user's roles.
     */
    public function roles(): HasMany
    {
        return $this->hasMany(UserRole::class);
    }

    /**
     * Check if user has a specific role.
     */
    public function hasRole(string $role): bool
    {
        return $this->roles()->where('role', $role)->exists();
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if user is super admin (RBC).
     */
    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin');
    }

    /**
     * Get opportunities created by this user (if brand).
     */
    public function opportunities(): HasMany
    {
        return $this->hasMany(Opportunity::class, 'brand_id');
    }

    /**
     * Get applications submitted by this user (if influencer).
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    /**
     * Get collaborations where this user is the influencer.
     */
    public function collaborationsAsInfluencer(): HasMany
    {
        return $this->hasMany(Collaboration::class, 'user_id');
    }

    /**
     * Get collaborations where this user is the brand.
     */
    public function collaborationsAsBrand(): HasMany
    {
        return $this->hasMany(Collaboration::class, 'brand_id');
    }

    /**
     * Get the user's balance.
     */
    public function balance(): HasOne
    {
        return $this->hasOne(UserBalance::class);
    }

    /**
     * Get the user's payments.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get the user's payment requests.
     */
    public function paymentRequests(): HasMany
    {
        return $this->hasMany(PaymentRequest::class);
    }

    // ==========================================
    // PARRAINAGE SYSTEM RELATIONS
    // ==========================================

    /**
     * Get the parrainage relationship if this user is a filleul (sponsored influencer).
     * Each influencer can have only ONE parrain.
     */
    public function parrainage(): HasOne
    {
        return $this->hasOne(Parrainage::class, 'filleul_id');
    }

    /**
     * Get all filleuls (sponsored influencers) if this user is a POP PARRAIN.
     */
    public function filleuls(): HasMany
    {
        return $this->hasMany(Parrainage::class, 'parrain_id');
    }

    /**
     * Get all commissions received by this user if they are a POP PARRAIN.
     */
    public function commissionsRecues(): HasManyThrough
    {
        return $this->hasManyThrough(
            Commission::class,
            Parrainage::class,
            'parrain_id',     // FK on parrainages
            'parrainage_id',  // FK on commissions
            'id',             // PK on users (this)
            'id'              // PK on parrainages
        );
    }

    /**
     * Get all invitation codes generated by this user if they are a POP PARRAIN.
     */
    public function codesParrain(): HasMany
    {
        return $this->hasMany(InvitationCode::class, 'parrain_id');
    }

    // ==========================================
    // PARRAINAGE SYSTEM HELPER METHODS
    // ==========================================

    /**
     * Check if this user is a POP PARRAIN.
     */
    public function isParrain(): bool
    {
        return $this->hasRole('parrain');
    }

    /**
     * Get the dashboard route that matches the user's role.
     */
    public function dashboardRoute(): string
    {
        if ($this->isAdmin()) {
            return route('filament.admin.pages.dashboard', absolute: false);
        }

        if ($this->isParrain()) {
            return route('parrain.dashboard', absolute: false);
        }

        return route('dashboard', absolute: false);
    }

    /**
     * Check if this user has a parrain (is a filleul).
     */
    public function hasParrain(): bool
    {
        return $this->parrainage()->exists();
    }

    /**
     * Get the parrain of this user (if they have one).
     */
    public function getParrain(): ?User
    {
        return $this->parrainage?->parrain;
    }

    /**
     * Get dashboard stats for a POP PARRAIN.
     *
     * @return array|null Returns null if user is not a parrain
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
            ],
        ];
    }

    /**
     * Get stats for a filleul (if this user has a parrain).
     *
     * @return array|null Returns null if user doesn't have a parrain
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

    /**
     * Get the name attribute (accessor for Filament compatibility)
     */
    public function getNameAttribute(): string
    {
        return $this->pseudonyme ?? $this->email ?? 'User';
    }

    /**
     * Get the name for Filament display.
     */
    public function getFilamentName(): string
    {
        // Use pseudonyme for Filament display
        return $this->pseudonyme ?? $this->email ?? 'User';
    }

    /**
     * Determine if the user can access the Filament admin panel.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        // Only admin users can access Filament
        return $this->isAdmin();
    }
}
