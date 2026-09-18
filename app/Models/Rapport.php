<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rapport extends Model
{
    use HasFactory;

    protected $table = 'rapports';

    protected $fillable = [
        'type',
        'titre',
        'partenaire_id',
        'date_debut',
        'date_fin',
        'nb_transactions',
        'nb_reussies',
        'nb_echouees',
        'montant_total',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'nb_transactions' => 'integer',
        'nb_reussies' => 'integer',
        'nb_echouees' => 'integer',
        'montant_total' => 'decimal:2',
    ];

    /**
     * Relations
     */

    // Un rapport peut être limité à un partenaire (null = tous les partenaires)
    public function partenaire(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class);
    }

    /**
     * Taux de réussite calculé (%), jamais stocké pour éviter la désynchronisation.
     */
    public function getTauxReussiteAttribute(): float
    {
        if ($this->nb_transactions <= 0) {
            return 0.0;
        }

        return round(($this->nb_reussies / $this->nb_transactions) * 100, 1);
    }
}
