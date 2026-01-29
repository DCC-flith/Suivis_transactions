<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CumulVente extends Model
{
    use HasFactory;

    protected $table = 'cumul_ventes';

    protected $fillable = [
        'partenaire_id',
        'date_vente',
        'nb_transactions',
        'montant_total',
        'nb_reussies',
        'nb_echouees',

    ];

    protected $casts = [
        'date_vente' => 'datetime',
        'nb_transactions' => 'integer',
        'montant_total' => 'decimal:2',
        'nb_reussies' => 'integer',
        'nb_echouees' => 'integer',

    ];

    public function partenaire(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class);
    }
}
