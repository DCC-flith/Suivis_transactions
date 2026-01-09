<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CumulVente extends Model
{
    protected $fillable = [
        'partenaire_id',
        'date_vente',
        'nb_transactions',
        'montant_total',
        'kwh_total',
        'nb_reussies',
        'nb_echouees',
        'taux_reussite'
    ];

    protected $casts = [
        'date_vente' => 'date',
        'montant_total' => 'decimal:2',
        'kwh_total' => 'decimal:2',
        'taux_reussite' => 'decimal:2',
    ];

    public function partenaire(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class);
    }
}
