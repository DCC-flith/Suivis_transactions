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
        'fichier_import_id',
        'reference',
        'numero_compteur',
        'date_transaction',
        'unite',
        'operateur',
        'numero_recu',
        'kwh',
        'montant_achat',
        'jeton',
        'echec',
        'client',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'date_transaction' => 'datetime',
        'kwh' => 'decimal:2',
        'montant_achat' => 'decimal:2',
        'echec' => 'boolean',
    ];

    /**
     * Relations
     */

    // Une transaction appartient à un partenaire
    public function partenaire(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class);
    }

    // Une transaction appartient à un fichier d'import
    public function fichierImport(): BelongsTo
    {
        return $this->belongsTo(FichierImport::class);
    }

    // Une transaction appartient à un client
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Scopes utiles
     */

    // Transactions réussies (non échouées)
    public function scopeReussies($query)
    {
        return $query->where('echec', false);
    }

    // Transactions échouées
    public function scopeEchouees($query)
    {
        return $query->where('echec', true);
    }

    // Transactions par période
    public function scopeParPeriode($query, $dateDebut, $dateFin)
    {
        return $query->whereBetween('date_transaction', [$dateDebut, $dateFin]);
    }
}
