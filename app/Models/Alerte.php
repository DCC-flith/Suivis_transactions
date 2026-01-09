<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alerte extends Model
{
    protected $fillable = [
        'partenaire_id',
        'type',
        'titre',
        'message',
        'priorite',
        'lu',
        'date_alerte'
    ];

    protected $casts = [
        'lu' => 'boolean',
        'date_alerte' => 'datetime',
    ];

    public function partenaire(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class);
    }

    public function scopeNonLues($query)
    {
        return $query->where('lu', false);
    }

    public function scopeParPriorite($query, $priorite)
    {
        return $query->where('priorite', $priorite);
    }
}
