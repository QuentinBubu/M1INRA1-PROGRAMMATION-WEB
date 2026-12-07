<?php

namespace App\Models;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\QueryParameter;
use App\Support\Categories;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ApiResource(
    operations: [
        new GetCollection(
            parameters: [
                'typeP' => new QueryParameter(required: false),
            ]
        ),
        new Get(),
    ]
)]
class Produit extends Model
{
    use HasFactory;

    protected $table = 'produit';
    protected $primaryKey = 'id_p';
    public $timestamps = false;
    protected $fillable = [
        'type_p',
        'designation_p',
        'prix_ht',
        'date_in',
        'stock_p',
        'ppromo',
        'image',
    ];
    protected $appends = ['prix_final', 'image_url'];

    public function getPrixFinalAttribute(): float
    {
        if (! empty($this->ppromo)) {
            $remise = ((float) $this->prix_ht * $this->ppromo) / 100;

            return round((float) $this->prix_ht - $remise, 2);
        }

        return (float) $this->prix_ht;
    }

    public static function rules(): array
    {
        return [
            'type_p' => 'required|string|max:100',
            'designation_p' => 'required|string|max:255',
            'prix_ht' => 'required|numeric|min:0',
            'stock_p' => 'integer|min:0',
            'date_in' => 'required|date',
            'ppromo' => 'nullable|integer|min:1|max:99',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ];
    }

    public function getImageUrlAttribute(): string
    {
        if (empty($this->image)) {
            return asset('images/default-product.png');
        }

        return asset('storage/' . $this->image);
    }

    public function historiquePrix(): HasMany
    {
        return $this->hasMany(ProduitPrixHistorique::class, 'produit_id', 'id_p')
            ->latest('created_at');
    }

    /**
     * Catégories du JSON + types déjà présents en base (données historiques).
     *
     * @return array<int, string>
     */
    public static function typeOptions(): array
    {
        return collect(Categories::names())
            ->merge(Produit::query()->distinct()->orderBy('type_p')->pluck('type_p'))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Filtre par type et applique le tri demandé.
     */
    public function scopeFilterAndSort(Builder $query, ?string $type, ?string $sort): Builder
    {
        $query->when($type, fn (Builder $builder, string $value) => $builder->where('type_p', $value));

        return match ($sort) {
            'prix_asc' => $query->orderByRaw('(prix_ht * (1 - IFNULL(ppromo, 0) / 100)) asc'),
            'prix_desc' => $query->orderByRaw('(prix_ht * (1 - IFNULL(ppromo, 0) / 100)) desc'),
            'designation' => $query->orderBy('designation_p'),
            default => $query->orderByDesc('id_p'),
        };
    }

    protected static function booted(): void
    {
        static::addGlobalScope('filterByType', function (Builder $builder) {
            $request = request();

            // Le filtre automatique ne concerne que l'API ; le web filtre explicitement.
            if (! $request->is('api/*')) {
                return;
            }

            if ($request->has('typeP')) {
                $builder->where('type_p', $request->query('typeP'));
            } elseif ($request->has('type_p')) {
                $builder->where('type_p', $request->query('type_p'));
            }
        });
    }
}
