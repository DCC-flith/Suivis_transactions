<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partenaire extends Model
{
    use SoftDeletes;

    /**
     * Les champs autorisés en écriture (mass assignment)
     */
    protected $fillable = [
        'nom',
        'numero_caisse',
        'email',
        'mot_de_passe',
        'type',
        'code_partenaire',
    ];

    /**
     * Champs cachés lors des réponses JSON
     */
    protected $hidden = [
        'mot_de_passe',
    ];

    /**
     * Relations
     */

    // Un partenaire possède plusieurs transactions
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    // Un partenaire peut importer plusieurs fichiers
    public function fichierImports(): HasMany
    {
        return $this->hasMany(FichierImport::class);
    }

    // Un partenaire peut avoir plusieurs alertes
    public function alertes(): HasMany
    {
        return $this->hasMany(Alerte::class);
    }

    // Un partenaire possède plusieurs cumuls de ventes
    public function cumulVentes(): HasMany
    {
        return $this->hasMany(CumulVente::class);
    }

    // Un partenaire peut avoir plusieurs rapports
    public function rapports(): HasMany
    {
        return $this->hasMany(Rapport::class);
    }
}

