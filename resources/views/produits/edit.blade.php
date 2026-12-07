<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Modifier un produit</title>
</head>
<body class="products-page">
    @include('partials.navbar')
    <main class="product-card">
        <h1>Modifier le produit</h1>

        @if ($errors->any())
            <div class="error-message" role="alert">
                <p>Corrige les erreurs suivantes :</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $types = $categories;
            if ($produit->type_p !== '' && ! in_array($produit->type_p, $types, true)) {
                $types[] = $produit->type_p;
            }
        @endphp

        <form action="/produits/{{ $produit->id_p }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="type_p">Type de produit</label>
                <select id="type_p" name="type_p" required>
                    @foreach ($types as $type)
                        <option value="{{ $type }}" @selected(old('type_p', $produit->type_p) === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="designation_p">Désignation</label>
                <input type="text" id="designation_p" name="designation_p" maxlength="255"
                       value="{{ old('designation_p', $produit->designation_p) }}" required>
            </div>

            <div class="form-group">
                <label for="prix_ht">Prix HT (€)</label>
                <input type="number" id="prix_ht" name="prix_ht" step="0.01" min="0"
                       value="{{ old('prix_ht', $produit->prix_ht) }}" required>
            </div>

            <div class="form-group">
                <label for="ppromo">Promotion (%)</label>
                <input type="number" id="ppromo" name="ppromo" min="1" max="99"
                       value="{{ old('ppromo', $produit->ppromo) }}"
                       placeholder="Laisser vide si aucune promotion">
            </div>

            <div class="form-group">
                <label for="stock_p">Stock</label>
                <input type="number" id="stock_p" name="stock_p" min="0"
                       value="{{ old('stock_p', $produit->stock_p) }}">
            </div>

            <div class="form-group">
                <label for="date_in">Date d'entrée</label>
                <input type="date" id="date_in" name="date_in"
                       value="{{ old('date_in', $produit->date_in) }}" required>
            </div>

            <div class="form-group">
                <label for="image">Image du produit</label>
                <img
                    class="current-image"
                    src="{{ $produit->image_url }}"
                    alt="{{ $produit->designation_p }}"
                    width="160"
                    height="120"
                >
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
                <small>
                    {{ $produit->image ? 'Image actuelle. Choisir un fichier la remplacera.' : 'Aucune image : le visuel générique est utilisé.' }}
                    JPG, PNG ou WebP — 2 Mo maximum.
                </small>
            </div>

            <button type="submit">Enregistrer les modifications</button>
        </form>

        @if ($produit->historiquePrix->isNotEmpty())
            <section class="price-history">
                <h2>Historique des prix</h2>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Date</th>
                                <th scope="col">Prix HT</th>
                                <th scope="col">Promo</th>
                                <th scope="col">Prix final</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produit->historiquePrix as $historique)
                                @php
                                    $prixFinal = $historique->ppromo
                                        ? round((float) $historique->prix_ht * (1 - $historique->ppromo / 100), 2)
                                        : (float) $historique->prix_ht;
                                @endphp
                                <tr>
                                    <td>{{ $historique->created_at?->format('d/m/Y H:i') ?? '—' }}</td>
                                    <td>{{ number_format((float) $historique->prix_ht, 2, ',', ' ') }} €</td>
                                    <td>
                                        @if ($historique->ppromo)
                                            <span class="promo-badge">-{{ $historique->ppromo }} %</span>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>{{ number_format($prixFinal, 2, ',', ' ') }} €</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        <p><a href="/produits">Retour à la liste des produits</a></p>
    </main>
</body>
</html>
