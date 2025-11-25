<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Opportunity Model
 *
 * Represents a campaign/opportunity created by brands for influencers.
 *
 * @property string $id
 * @property string $brand_id
 * @property string $title
 * @property string $description
 * @property string $campaign_type (story|post|video|event)
 * @property string $sector
 * @property int $budget_min
 * @property int $budget_max
 * @property string $currency
 * @property \Carbon\Carbon $deadline
 * @property int $spots_total
 * @property int $spots_filled
 * @property array $requirements
 * @property array $deliverables
 * @property array|null $target_audience
 * @property string $status (draft|active|paused|completed|cancelled)
 * @property bool $is_featured
 * @property \Carbon\Carbon|null $published_at
 * @property \Carbon\Carbon|null $expires_at
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Opportunity extends Model
{
    use HasFactory, HasUuids;

    /**
     * Indicates if the IDs are auto-incrementing.
     */
    public $incrementing = false;

    /**
     * The data type of the auto-incrementing ID.
     */
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'brand_id',
        'title',
        'description',
        'campaign_type',
        'sector',
        'budget_min',
        'budget_max',
        'currency',
        'deadline',
        'spots_total',
        'spots_filled',
        'requirements',
        'deliverables',
        'target_audience',
        'status',
        'approval_status',
        'created_by',
        'approved_by_parrain',
        'approved_by_admin',
        'review_notes',
        'is_featured',
        'published_at',
        'expires_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'deadline' => 'datetime',
        'published_at' => 'datetime',
        'expires_at' => 'datetime',
        'requirements' => 'array',
        'deliverables' => 'array',
        'target_audience' => 'array',
        'is_featured' => 'boolean',
        'budget_min' => 'integer',
        'budget_max' => 'integer',
        'spots_total' => 'integer',
        'spots_filled' => 'integer',
        'review_notes' => 'string',
    ];

    /**
     * Get the brand (user) that owns this opportunity.
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(User::class, 'brand_id');
    }

    /**
     * Creator (influenceur ou marque) ayant proposé la campagne.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the applications for this opportunity.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    /**
     * Get the collaborations for this opportunity.
     */
    public function collaborations(): HasMany
    {
        return $this->hasMany(Collaboration::class);
    }

    /**
     * Scope: Active opportunities (status=active, not expired, has available spots)
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
            ->where('approval_status', 'approved')
            ->where('deadline', '>', now())
            ->whereColumn('spots_filled', '<', 'spots_total');
    }

    /**
     * Scope: Opportunités approuvées (peu importe le statut).
     */
    public function scopeApproved($query)
    {
        return $query->where('approval_status', 'approved');
    }

    /**
     * Scope: visibles pour les influenceurs (approuvées, actives, non expirées, avec places).
     */
    public function scopeVisibleToInfluencers($query)
    {
        return $query->approved()
            ->where('status', 'active')
            ->where('deadline', '>', now())
            ->whereColumn('spots_filled', '<', 'spots_total');
    }

    /**
     * Scope: Featured opportunities
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope: Filter by sector
     */
    public function scopeBySector($query, string $sector)
    {
        return $query->where('sector', $sector);
    }

    /**
     * Scope: Filter by campaign type
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('campaign_type', $type);
    }

    /**
     * Check if a user is eligible for this opportunity
     */
    public function isEligible(User $user): bool
    {
        $requirements = $this->requirements ?? [];

        // Check if user has a profile
        if (!$user->profile) {
            return false;
        }

        // Check minimum followers
        if (isset($requirements['min_followers'])) {
            if ($user->profile->total_followers < $requirements['min_followers']) {
                return false;
            }
        }

        // Check engagement score
        if (isset($requirements['engagement_min'])) {
            if ($user->profile->engagement_score < $requirements['engagement_min']) {
                return false;
            }
        }

        // Check required platforms
        if (isset($requirements['platforms']) && !empty($requirements['platforms'])) {
            $userPlatforms = $user->socialAccounts->pluck('platform')->toArray();
            $requiredPlatforms = $requirements['platforms'];

            foreach ($requiredPlatforms as $platform) {
                if (!in_array($platform, $userPlatforms)) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Check if there are available spots
     */
    public function hasAvailableSpots(): bool
    {
        return $this->spots_filled < $this->spots_total;
    }

    /**
     * Increment the spots filled counter
     */
    public function incrementSpotsFilled(): void
    {
        $this->increment('spots_filled');
    }

    /**
     * Check if all spots are filled
     */
    public function isFull(): bool
    {
        return $this->spots_filled >= $this->spots_total;
    }

    /**
     * Get the budget range as a formatted string
     */
    public function getBudgetRangeAttribute(): string
    {
        return number_format($this->budget_min) . ' - ' . number_format($this->budget_max) . ' ' . $this->currency;
    }

    /**
     * Get the number of remaining spots
     */
    public function getSpotsRemainingAttribute(): int
    {
        return max(0, $this->spots_total - $this->spots_filled);
    }

    /**
     * Check if the opportunity has expired
     */
    public function getIsExpiredAttribute(): bool
    {
        return $this->deadline < now();
    }
}
