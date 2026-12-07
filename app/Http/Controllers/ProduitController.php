<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Support\Categories;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProduitController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'type_p' => $request->query('type_p'),
            'sort' => $request->query('sort', 'recent'),
        ];

        return view('produits.index', [
            'produits' => $this->filteredQuery($filters)->get(),
            'categories' => Produit::typeOptions(),
            'filters' => $filters,
        ]);
    }

    public function edit(int $id_p): View
    {
        return view('produits.edit', [
            'produit' => Produit::query()->with('historiquePrix')->findOrFail($id_p),
            'categories' => Categories::names(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate(Produit::rules());

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('produits', 'public');
        }

        $produit = Produit::create($validated);
        $this->recordPriceHistory($produit);

        return response()->json($produit, 201);
    }

    public function update(Request $request, int $id_p): RedirectResponse
    {
        $produit = Produit::query()->findOrFail($id_p);
        $validated = $request->validate(Produit::rules());

        if ($request->hasFile('image')) {
            if ($produit->image) {
                Storage::disk('public')->delete($produit->image);
            }

            $validated['image'] = $request->file('image')->store('produits', 'public');
        } else {
            // Aucun nouveau fichier : on conserve l'image existante.
            unset($validated['image']);
        }

        $produit->fill($validated);
        $prixAChange = $produit->isDirty(['prix_ht', 'ppromo']);
        $produit->save();

        if ($prixAChange) {
            $this->recordPriceHistory($produit);
        }

        return redirect('/produits')->with('success', 'Produit modifié avec succès.');
    }

    public function destroy(int $id_p): RedirectResponse
    {
        $produit = Produit::query()->findOrFail($id_p);

        if ($produit->image) {
            Storage::disk('public')->delete($produit->image);
        }

        $produit->delete();

        return redirect('/produits')->with('success', 'Produit supprimé avec succès.');
    }

    private function filteredQuery(array $filters): Builder
    {
        return Produit::query()->filterAndSort($filters['type_p'] ?? null, $filters['sort'] ?? null);
    }

    private function recordPriceHistory(Produit $produit): void
    {
        $produit->historiquePrix()->create([
            'prix_ht' => $produit->prix_ht,
            'ppromo' => $produit->ppromo ?: null,
        ]);
    }
}
