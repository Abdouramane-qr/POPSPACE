<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PopStar extends Model
{
    use HasFactory, HasUuids;

    /**
     * Custom table name (migration crée `popstars` sans underscore).
     *
     * @var string
     */
    protected $table = 'popstars';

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
     * @var array<int, string>
     */
    protected $fillable = [
        'nom',
        'prenoms',
        'pseudonyme',
        'photo_url',
        'email',
        'pays',
        'ville',
        'whatsapp_number',
        'payment_account',
        'fee_visual',
        'fee_video',
        'category',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'fee_visual' => 'integer',
        'fee_video' => 'integer',
    ];
}
