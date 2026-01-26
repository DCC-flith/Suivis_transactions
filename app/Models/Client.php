<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use SoftDeletes;

    /**
     * Champs autorisés en écriture
     */
    protected $fillable = [
        'nom',
        'reference',
        'numero_compteur',
    ];

    /**
     * Relations
     */

    // Un client peut avoir plusieurs transactions
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
