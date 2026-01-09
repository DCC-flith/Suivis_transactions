<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rapport extends Model
{
    protected $fillable = [
        'partenaire_id',
        'user_id',
        'type',
        'titre',
        'date_debut',
        'date_fin',
        'nb_transactions',
        'montant_total',
        'nb_reussies',
        'nb_echouees',
        'fichier_path'
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'montant_total' => 'decimal:2',
    ];

    public function partenaire(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTauxReussiteAttribute()
    {
        if ($this->nb_transactions == 0)
            return 0;
        return round(($this->nb_reussies / $this->nb_transactions) * 100, 2);
    }
}
