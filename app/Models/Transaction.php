<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'partenaire_id',
        'client_id',
        'numero_compteur',
        'reference_transaction',
        'numero_recu',
        'date_transaction',
        'montant',
        'kwh',
        'jeton',
        'statut',
        'message_erreur',
        'operateur_unite'
    ];

    protected $casts = [
        'date_transaction' => 'datetime',
        'montant' => 'decimal:2',
        'kwh' => 'decimal:2',
    ];

    public function partenaire(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function scopeReussies($query)
    {
        return $query->where('statut', 'reussie');
    }

    public function scopeEchouees($query)
    {
        return $query->where('statut', 'echouee');
    }

    public function scopeParPartenaire($query, $partenaireId)
    {
        return $query->where('partenaire_id', $partenaireId);
    }

    public function scopeParPeriode($query, $dateDebut, $dateFin)
    {
        return $query->whereBetween('date_transaction', [$dateDebut, $dateFin]);
    }
}
