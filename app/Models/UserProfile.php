<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    use HasUuids;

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
     * @var array
     */
    protected $fillable = [
        'user_id',
        'nom',
        'prenoms',
        'annee_naissance',
        'pays',
        'ville',
        'quartier',
        'adresse_complete',
        'profession',
        'domaine_specifique',
        'numero_paiement_mobile',
        'newsletter_consent',
        'total_followers',
        'engagement_score',
        'influence_verified',
        'avatar_url',
        'genre',
        'daily_views_quota',
        'platform_views_quota',
        'estimated_earning',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'annee_naissance' => 'integer',
        'newsletter_consent' => 'boolean',
        'total_followers' => 'integer',
        'engagement_score' => 'decimal:2',
        'influence_verified' => 'boolean',
        'genre' => 'string',
        'daily_views_quota' => 'integer',
        'platform_views_quota' => 'array',
        'estimated_earning' => 'integer',
    ];

    /**
     * Get the user that owns the profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
