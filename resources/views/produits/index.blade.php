<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gestion des produits</title>
</head>
<body class="products-page">
    @include('partials.navbar')
    <main class="product-card">
        <h1>Gestion des produits</h1>

        @if (session('success'))
            <p class="success-message" role="status">{{ session('success') }}</p>
        @endif

        <p><a href="/addProduct">Ajouter un produit</a></p>

        @php
            $types = $categories;
            $selectedType = $filters['type_p'] ?? '';
            if ($selectedType !== '' && ! in_array($selectedType, $types, true)) {
                $types[] = $selectedType;
            }
        @endphp

        <form method="GET" action="/produits" class="filters">
            <div class="form-group">
                <label for="filter-type">Type de produit</label>
                <select id="filter-type" name="type_p">
                    <option value="">Tous les types</option>
                    @foreach ($types as $type)
                        <option value="{{ $type }}" @selected($selectedType === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="filter-sort">Trier par</label>
                <select id="filter-sort" name="sort">
                    <option value="recent" @selected(($filters['sort'] ?? '') === 'recent')>Plus récents</option>
                    <option value="designation" @selected(($filters['sort'] ?? '') === 'designation')>Nom (A → Z)</option>
                    <option value="prix_asc" @selected(($filters['sort'] ?? '') === 'prix_asc')>Prix croissant</option>
                    <option value="prix_desc" @selected(($filters['sort'] ?? '') === 'prix_desc')>Prix décroissant</option>
                </select>
            </div>

            <div class="filters__actions">
                <button type="submit">Appliquer</button>
                <a href="/produits">Réinitialiser</a>
            </div>
        </form>

        @if ($produits->isEmpty())
            <p>Aucun produit ne correspond à ce filtre.</p>
        @else
            <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Image</th>
                        <th scope="col">Type</th>
                        <th scope="col">Désignation</th>
                        <th scope="col">Prix HT</th>
                        <th scope="col">Promo</th>
                        <th scope="col">Prix final</th>
                        <th scope="col">Stock</th>
                        <th scope="col">Date d'entrée</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($produits as $produit)
                        <tr>
                            <td>
                                <img
                                    class="product-thumb"
                                    src="{{ $produit->image_url }}"
                                    alt="{{ $produit->designation_p }}"
                                    width="64"
                                    height="48"
                                    loading="lazy"
                                >
                            </td>
                            <td>{{ $produit->type_p }}</td>
                            <td>{{ $produit->designation_p }}</td>
                            <td>{{ number_format((float) $produit->prix_ht, 2, ',', ' ') }} €</td>
                            <td>
                                @if ($produit->ppromo)
                                    <span class="promo-badge">-{{ $produit->ppromo }} %</span>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                <strong>{{ number_format((float) $produit->prix_final, 2, ',', ' ') }} €</strong>
                                @if ($produit->ppromo)
                                    <span class="price-old">{{ number_format((float) $produit->prix_ht, 2, ',', ' ') }} €</span>
                                @endif
                            </td>
                            <td>{{ $produit->stock_p }}</td>
                            <td>{{ $produit->date_in }}</td>
                            <td class="actions">
                                <a href="/produits/{{ $produit->id_p }}/edit">Modifier</a>
                                <form action="/produits/{{ $produit->id_p }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button class="delete-button" type="submit" onclick="return confirm('Supprimer ce produit ?')">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        @endif
    </main>
</body>
</html>
