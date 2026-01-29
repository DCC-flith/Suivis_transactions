<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FichierImport extends Model
{
    protected $fillable = [
        'partenaire_id',
        'fichier_source',
        'date_import',
        'statut',
        'nb_lignes_total',
        'nom_partenaire',
        'nom_fichier',
        'chemin_fichier',
    ];

    protected $casts = [
        'date_import' => 'datetime',
    ];

    /**
     * Relations
     */

    // Un fichier importé appartient à un partenaire
    public function partenaire(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class);
    }

    // Un fichier importé contient plusieurs transactions
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
