<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

/**
 * Commission Model
 *
 * Represents a commission earned by a POP PARRAIN from their filleul's earnings.
 * Created automatically when a filleul's payment is completed (type=earning).
 *
 * @property string $id
 * @property string $parrainage_id Sponsorship relationship
 * @property string $payment_id Source payment from filleul
 * @property int $filleul_earnings Amount earned by filleul in FCFA
 * @property float $commission_rate Commission rate applied in %
 * @property int $commission_amount Commission amount for parrain in FCFA
 * @property string $status (pending|paid|cancelled)
 * @property \Carbon\Carbon|null $paid_at Date when commission was paid
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Commission extends Model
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
        'parrainage_id',
        'payment_id',
        'filleul_earnings',
        'commission_rate',
        'commission_amount',
        'status',
        'paid_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'filleul_earnings' => 'integer',
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'integer',
        'paid_at' => 'datetime',
    ];

    // ==========================================
    // RELATIONS
    // ==========================================

    /**
     * Get the sponsorship relationship.
     */
    public function parrainage(): BelongsTo
    {
        return $this->belongsTo(Parrainage::class);
    }

    /**
     * Get the source payment from filleul.
     */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    /**
     * Get the parrain who owns this commission (via parrainage).
     */
    public function parrain(): HasOneThrough
    {
        return $this->hasOneThrough(
            User::class,
            Parrainage::class,
            'id',           // FK on parrainages
            'id',           // PK on users
            'parrainage_id', // Local FK
            'parrain_id'    // FK on parrainages
        );
    }

    /**
     * Get the filleul who generated this commission (via parrainage).
     */
    public function filleul(): HasOneThrough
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

    /**
     * Scope: Pending commissions only
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope: Paid commissions only
     */
    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    /**
     * Scope: Cancelled commissions only
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    /**
     * Scope: Filter by parrain ID
     */
    public function scopeByParrain($query, string $parrainId)
    {
        return $query->whereHas('parrainage', function ($q) use ($parrainId) {
            $q->where('parrain_id', $parrainId);
        });
    }

    /**
     * Scope: Filter by filleul ID
     */
    public function scopeByFilleul($query, string $filleulId)
    {
        return $query->whereHas('parrainage', function ($q) use ($filleulId) {
            $q->where('filleul_id', $filleulId);
        });
    }

    /**
     * Scope: This month's commissions
     */
    public function scopeThisMonth($query)
    {
        return $query->whereBetween('created_at', [
            now()->startOfMonth(),
            now()->endOfMonth()
        ]);
    }

    // ==========================================
    // BUSINESS LOGIC METHODS
    // ==========================================

    /**
     * Mark this commission as paid.
     *
     * @return bool
     */
    public function markAsPaid(): bool
    {
        return $this->update([
            'status' => 'paid',
            'paid_at' => now()
        ]);
    }

    /**
     * Cancel this commission.
     *
     * @return bool
     */
    public function cancel(): bool
    {
        return $this->update([
            'status' => 'cancelled'
        ]);
    }

    /**
     * Check if commission is payable.
     * A commission is payable if it's pending and the parrainage is active.
     */
    public function isPayable(): bool
    {
        return $this->status === 'pending' && $this->parrainage->isActive();
    }

    /**
     * Check if commission is pending.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if commission is paid.
     */
    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    /**
     * Check if commission is cancelled.
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * Get the parrain owner (direct access via loaded relationship).
     */
    public function getParrainOwner(): User
    {
        return $this->parrainage->parrain;
    }

    /**
     * Get the filleul source (direct access via loaded relationship).
     */
    public function getFilleulSource(): User
    {
        return $this->parrainage->filleul;
    }
}
