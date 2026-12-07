<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProduitPrixHistorique extends Model
{
    protected $table = 'produit_prix_historique';

    public $timestamps = false;

    protected $fillable = [
        'produit_id',
        'prix_ht',
        'ppromo',
        'created_at',
    ];

    protected $casts = [
        'prix_ht' => 'decimal:2',
        'ppromo' => 'integer',
        'created_at' => 'datetime',
    ];

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class, 'produit_id', 'id_p');
    }
}
