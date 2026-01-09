<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FichierImport extends Model
{
    protected $fillable = [
        'partenaire_id',
        'nom_fichier',
        'chemin_fichier',
        'date_import',
        'nb_lignes_total',
        'nb_lignes_importees',
        'nb_lignes_rejetees',
        'statut',
        'erreurs',
        'date_debut',
        'date_fin',
        'metadata'
    ];

    protected $casts = [
        'date_import' => 'date',
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
        'metadata' => 'array',
    ];

    public function partenaire(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class);
    }
}
