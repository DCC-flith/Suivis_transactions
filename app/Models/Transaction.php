<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use SoftDeletes;

    /**
     * Champs autorisés en écriture
     */
    protected $fillable = [
        'partenaire_id',
        'date_transaction',
        'numero_recu',
        'kwh',
        'montant_achat',
        'jeton',
        'statut',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'date_transaction' => 'datetime',
        'kwh' => 'decimal:2',
        'montant_achat' => 'decimal:2',
    ];

    /**
     * Relations
     */

    // Une transaction appartient à un partenaire
    public function partenaire(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class);
    }

    /**
     * Scopes utiles
     */

    public function scopeReussies($query)
    {
        return $query->where('statut', 'reussie');
    }

    public function scopeEchouees($query)
    {
        return $query->where('statut', 'echouee');
    }

    public function scopeParPeriode($query, $dateDebut, $dateFin)
    {
        return $query->whereBetween('date_transaction', [$dateDebut, $dateFin]);
    }
}
