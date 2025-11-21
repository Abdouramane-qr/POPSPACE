<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Collaboration Model
 *
 * Represents an active collaboration between a brand and an influencer.
 * Created when an application is accepted.
 *
 * @property string $id
 * @property string $application_id
 * @property string $opportunity_id
 * @property string $user_id (influencer)
 * @property string $brand_id
 * @property string $status (in_progress|completed|cancelled)
 * @property int $agreed_budget
 * @property array|null $deliverables_status
 * @property string $payment_status (pending|processing|paid)
 * @property \Carbon\Carbon|null $payment_date
 * @property \Carbon\Carbon|null $contract_signed_at
 * @property \Carbon\Carbon $started_at
 * @property \Carbon\Carbon|null $completed_at
 * @property int|null $rating_by_brand (1-5)
 * @property int|null $rating_by_influencer (1-5)
 * @property string|null $review_by_brand
 * @property string|null $review_by_influencer
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Collaboration extends Model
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
        'application_id',
        'opportunity_id',
        'user_id',
        'brand_id',
        'status',
        'agreed_budget',
        'deliverables_status',
        'payment_status',
        'payment_date',
        'contract_signed_at',
        'started_at',
        'completed_at',
        'rating_by_brand',
        'rating_by_influencer',
        'review_by_brand',
        'review_by_influencer',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'deliverables_status' => 'array',
        'payment_date' => 'datetime',
        'contract_signed_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'agreed_budget' => 'integer',
        'rating_by_brand' => 'integer',
        'rating_by_influencer' => 'integer',
    ];

    /**
     * Get the application that created this collaboration.
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * Get the opportunity this collaboration is for.
     */
    public function opportunity(): BelongsTo
    {
        return $this->belongsTo(Opportunity::class);
    }

    /**
     * Get the influencer in this collaboration.
     */
    public function influencer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the brand in this collaboration.
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(User::class, 'brand_id');
    }

    /**
     * Scope: In progress collaborations
     */
    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    /**
     * Scope: Completed collaborations
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope: Filter by influencer
     */
    public function scopeByInfluencer($query, string $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope: Filter by brand
     */
    public function scopeByBrand($query, string $brandId)
    {
        return $query->where('brand_id', $brandId);
    }

    /**
     * Submit a deliverable
     *
     * @param string $deliverableId The ID of the deliverable being submitted
     * @param string $proofUrl URL to the proof/screenshot
     * @param string|null $notes Optional notes from the influencer
     * @return bool
     */
    public function submitDeliverable(string $deliverableId, string $proofUrl, ?string $notes = null): bool
    {
        $deliverables = $this->deliverables_status ?? [];

        foreach ($deliverables as &$deliverable) {
            if ($deliverable['id'] === $deliverableId) {
                $deliverable['status'] = 'submitted';
                $deliverable['submitted_at'] = now()->toISOString();
                $deliverable['proof_url'] = $proofUrl;
                if ($notes) {
                    $deliverable['notes'] = $notes;
                }
                break;
            }
        }

        $this->deliverables_status = $deliverables;
        return $this->save();
    }

    /**
     * Check if all deliverables have been submitted
     */
    public function allDeliverablesSubmitted(): bool
    {
        $deliverables = $this->deliverables_status ?? [];

        if (empty($deliverables)) {
            return false;
        }

        foreach ($deliverables as $deliverable) {
            if (!isset($deliverable['status']) || $deliverable['status'] !== 'submitted') {
                return false;
            }
        }

        return true;
    }

    /**
     * Complete the collaboration
     */
    public function complete(): bool
    {
        if (!$this->allDeliverablesSubmitted()) {
            return false;
        }

        $this->status = 'completed';
        $this->completed_at = now();
        return $this->save();
    }

    /**
     * Cancel the collaboration
     *
     * @param string $reason The reason for cancellation
     * @return bool
     */
    public function cancel(string $reason): bool
    {
        $this->status = 'cancelled';
        $this->admin_notes = $reason;
        return $this->save();
    }

    /**
     * Rate the collaboration by the brand
     *
     * @param int $rating Rating from 1 to 5
     * @param string|null $review Optional review text
     * @return bool
     */
    public function rateByBrand(int $rating, ?string $review = null): bool
    {
        if ($rating < 1 || $rating > 5) {
            return false;
        }

        $this->rating_by_brand = $rating;
        if ($review) {
            $this->review_by_brand = $review;
        }
        return $this->save();
    }

    /**
     * Rate the collaboration by the influencer
     *
     * @param int $rating Rating from 1 to 5
     * @param string|null $review Optional review text
     * @return bool
     */
    public function rateByInfluencer(int $rating, ?string $review = null): bool
    {
        if ($rating < 1 || $rating > 5) {
            return false;
        }

        $this->rating_by_influencer = $rating;
        if ($review) {
            $this->review_by_influencer = $review;
        }
        return $this->save();
    }

    /**
     * Get the progress percentage of deliverables
     */
    public function getProgressPercentageAttribute(): float
    {
        $deliverables = $this->deliverables_status ?? [];

        if (empty($deliverables)) {
            return 0;
        }

        $submittedCount = 0;
        foreach ($deliverables as $deliverable) {
            if (isset($deliverable['status']) && $deliverable['status'] === 'submitted') {
                $submittedCount++;
            }
        }

        return round(($submittedCount / count($deliverables)) * 100, 2);
    }

    /**
     * Get the pending (not submitted) deliverables
     */
    public function getPendingDeliverablesAttribute(): array
    {
        $deliverables = $this->deliverables_status ?? [];
        $pending = [];

        foreach ($deliverables as $deliverable) {
            if (!isset($deliverable['status']) || $deliverable['status'] !== 'submitted') {
                $pending[] = $deliverable;
            }
        }

        return $pending;
    }

    /**
     * Check if collaboration is in progress
     */
    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }

    /**
     * Check if collaboration is completed
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if collaboration is cancelled
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }
}
