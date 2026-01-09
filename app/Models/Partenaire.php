<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partenaire extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'numero_caisse',
        'nom',
        'type',
        'email',
        'mot_de_passe',
        'telephone',
        'contact_nom',
        'actif'
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    protected $hidden = [
        'mot_de_passe',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function fichierImports(): HasMany
    {
        return $this->hasMany(FichierImport::class);
    }

    public function alertes(): HasMany
    {
        return $this->hasMany(Alerte::class);
    }

    public function cumulVentes(): HasMany
    {
        return $this->hasMany(CumulVente::class);
    }

    public function rapports(): HasMany
    {
        return $this->hasMany(Rapport::class);
    }
}
