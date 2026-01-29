<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rapport extends Model
{
    use HasFactory;

    protected $table = 'rapports';

    protected $fillable = [
        'type',
        'date_rapport',
        'total_vente',
        'graphique',
    ];

    protected $casts = [
        'date_rapport' => 'date',
        // total_vente est string dans ta migration
        'total_vente' => 'string',
        'graphique' => 'string',
    ];
}
