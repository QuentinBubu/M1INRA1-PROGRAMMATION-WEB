<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $fillable = [
        'nom_client',
        'email_client',
        'user_id',
        'statut',
        'total_ht',
        'tva',
        'frais_livraison',
        'total_ttc',
    ];

    protected $casts = [
        'total_ht' => 'decimal:2',
        'tva' => 'decimal:2',
        'frais_livraison' => 'decimal:2',
        'total_ttc' => 'decimal:2',
    ];

    public function lignes(): HasMany
    {
        return $this->hasMany(LigneCommande::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
