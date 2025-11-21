<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * UserBalance Model
 *
 * Represents the financial balance of a user.
 *
 * @property string $id
 * @property string $user_id
 * @property int $available_balance Balance disponible en FCFA
 * @property int $pending_balance Gains en attente de validation en FCFA
 * @property int $total_earned Total gagné historique en FCFA
 * @property int $total_withdrawn Total retiré historique en FCFA
 * @property \Carbon\Carbon|null $last_transaction_at
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class UserBalance extends Model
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
        'user_id',
        'available_balance',
        'pending_balance',
        'total_earned',
        'total_withdrawn',
        'last_transaction_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'available_balance' => 'integer',
        'pending_balance' => 'integer',
        'total_earned' => 'integer',
        'total_withdrawn' => 'integer',
        'last_transaction_at' => 'datetime',
    ];

    /**
     * Get the user that owns this balance.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the total balance (available + pending)
     */
    public function getTotalBalanceAttribute(): int
    {
        return $this->available_balance + $this->pending_balance;
    }

    /**
     * Check if user can withdraw (minimum 5000 FCFA)
     */
    public function getCanWithdrawAttribute(): bool
    {
        return $this->available_balance >= 5000;
    }

    /**
     * Add pending earnings
     *
     * @param int $amount Amount in FCFA
     * @return bool
     */
    public function addPendingEarnings(int $amount): bool
    {
        $this->pending_balance += $amount;
        $this->last_transaction_at = now();
        return $this->save();
    }

    /**
     * Move pending balance to available balance
     *
     * @param int $amount Amount in FCFA
     * @return bool
     */
    public function movePendingToAvailable(int $amount): bool
    {
        if ($this->pending_balance < $amount) {
            return false;
        }

        $this->pending_balance -= $amount;
        $this->available_balance += $amount;
        $this->total_earned += $amount;
        $this->last_transaction_at = now();
        return $this->save();
    }

    /**
     * Deduct amount for withdrawal
     *
     * @param int $amount Amount in FCFA
     * @return bool
     */
    public function deductForWithdrawal(int $amount): bool
    {
        if ($this->available_balance < $amount) {
            return false;
        }

        $this->available_balance -= $amount;
        $this->total_withdrawn += $amount;
        $this->last_transaction_at = now();
        return $this->save();
    }

    /**
     * Refund a rejected withdrawal
     *
     * @param int $amount Amount in FCFA
     * @return bool
     */
    public function refundRejectedWithdrawal(int $amount): bool
    {
        $this->available_balance += $amount;
        $this->total_withdrawn -= $amount;
        $this->last_transaction_at = now();
        return $this->save();
    }
}
