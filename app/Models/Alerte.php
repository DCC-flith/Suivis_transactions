<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alerte extends Model
{
    /**
     * Champs autorisés en écriture
     */
    protected $fillable = [
        'partenaire_id',
        'message',
        'date_alerte',
        'type',
        'declencheur',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'date_alerte' => 'datetime',
    ];

    /**
     * Relations
     */

    // Une alerte appartient à un partenaire
    public function partenaire(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class);
    }
}
