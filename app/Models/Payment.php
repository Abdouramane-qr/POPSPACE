<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Payment Model
 *
 * Represents a payment transaction (earning or withdrawal).
 *
 * @property string $id
 * @property string|null $collaboration_id
 * @property string $user_id
 * @property string $type (earning|withdrawal)
 * @property int $amount Amount in FCFA
 * @property string $currency
 * @property string|null $method (orange_money|moov_money|coris_money|wave)
 * @property string|null $recipient_phone
 * @property string $status (pending|processing|completed|failed|cancelled)
 * @property string|null $transaction_id
 * @property string|null $failure_reason
 * @property string|null $processed_by
 * @property \Carbon\Carbon|null $processed_at
 * @property \Carbon\Carbon|null $completed_at
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Payment extends Model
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
        'collaboration_id',
        'user_id',
        'type',
        'amount',
        'currency',
        'method',
        'recipient_phone',
        'status',
        'transaction_id',
        'failure_reason',
        'processed_by',
        'processed_at',
        'completed_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'amount' => 'integer',
        'processed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the user associated with this payment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the collaboration associated with this payment (if earning).
     */
    public function collaboration(): BelongsTo
    {
        return $this->belongsTo(Collaboration::class);
    }

    /**
     * Get the admin who processed this payment.
     */
    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Scope: Earnings only
     */
    public function scopeEarnings($query)
    {
        return $query->where('type', 'earning');
    }

    /**
     * Scope: Withdrawals only
     */
    public function scopeWithdrawals($query)
    {
        return $query->where('type', 'withdrawal');
    }

    /**
     * Scope: Pending payments
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope: Completed payments
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Mark payment as processing
     *
     * @param string $adminId
     * @return bool
     */
    public function markAsProcessing(string $adminId): bool
    {
        $this->status = 'processing';
        $this->processed_by = $adminId;
        $this->processed_at = now();
        return $this->save();
    }

    /**
     * Mark payment as completed
     *
     * @param string|null $transactionId
     * @return bool
     */
    public function markAsCompleted(?string $transactionId = null): bool
    {
        $this->status = 'completed';
        $this->completed_at = now();
        if ($transactionId) {
            $this->transaction_id = $transactionId;
        }
        return $this->save();
    }

    /**
     * Mark payment as failed
     *
     * @param string $reason
     * @return bool
     */
    public function markAsFailed(string $reason): bool
    {
        $this->status = 'failed';
        $this->failure_reason = $reason;
        return $this->save();
    }

    /**
     * Check if payment is pending
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if payment is completed
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if payment is an earning
     */
    public function isEarning(): bool
    {
        return $this->type === 'earning';
    }

    /**
     * Check if payment is a withdrawal
     */
    public function isWithdrawal(): bool
    {
        return $this->type === 'withdrawal';
    }
}
