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
        'nb_lignes_importees',
        'nb_lignes_rejetees',
        'erreurs',
        'date_fin',
        'nom_partenaire',
        'nom_fichier',
        'chemin_fichier',
    ];

    protected $casts = [
        'date_import' => 'datetime',
        'date_fin' => 'datetime',
        'erreurs' => 'array',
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
