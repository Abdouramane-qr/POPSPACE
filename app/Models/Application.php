<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Application Model
 *
 * Represents an influencer's application to an opportunity.
 *
 * @property string $id
 * @property string $opportunity_id
 * @property string $user_id
 * @property string $status (pending|accepted|rejected|withdrawn)
 * @property string|null $pitch
 * @property int|null $proposed_budget
 * @property array|null $proposal_details
 * @property string|null $admin_notes
 * @property string|null $reviewed_by
 * @property \Carbon\Carbon|null $reviewed_at
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Application extends Model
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
        'opportunity_id',
        'user_id',
        'status',
        'pitch',
        'proposed_budget',
        'proposal_details',
        'admin_notes',
        'reviewed_by',
        'reviewed_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'reviewed_at' => 'datetime',
        'proposal_details' => 'array',
        'proposed_budget' => 'integer',
    ];

    /**
     * Get the opportunity this application belongs to.
     */
    public function opportunity(): BelongsTo
    {
        return $this->belongsTo(Opportunity::class);
    }

    /**
     * Get the user (influencer) who submitted this application.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the admin who reviewed this application.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Get the collaboration created from this application (if accepted).
     */
    public function collaboration(): HasOne
    {
        return $this->hasOne(Collaboration::class);
    }

    /**
     * Scope: Pending applications
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope: Accepted applications
     */
    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    /**
     * Scope: Rejected applications
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Scope: Filter by user
     */
    public function scopeByUser($query, string $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Accept this application
     *
     * @param string $reviewerId The ID of the admin accepting the application
     * @param string|null $notes Optional admin notes
     * @return bool
     */
    public function accept(string $reviewerId, ?string $notes = null): bool
    {
        $this->status = 'accepted';
        $this->reviewed_by = $reviewerId;
        $this->reviewed_at = now();
        $this->admin_notes = $notes;

        return $this->save();
    }

    /**
     * Reject this application
     *
     * @param string $reviewerId The ID of the admin rejecting the application
     * @param string $reason The reason for rejection
     * @return bool
     */
    public function reject(string $reviewerId, string $reason): bool
    {
        $this->status = 'rejected';
        $this->reviewed_by = $reviewerId;
        $this->reviewed_at = now();
        $this->admin_notes = $reason;

        return $this->save();
    }

    /**
     * Withdraw this application (by the user)
     *
     * @return bool
     */
    public function withdraw(): bool
    {
        if ($this->status !== 'pending') {
            return false;
        }

        $this->status = 'withdrawn';
        return $this->save();
    }

    /**
     * Check if this application is pending
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if this application is accepted
     */
    public function isAccepted(): bool
    {
        return $this->status === 'accepted';
    }

    /**
     * Check if this application is rejected
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }
}
