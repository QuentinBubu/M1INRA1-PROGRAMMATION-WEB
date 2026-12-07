<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="csrf-token" content="<?= csrf_token() ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="<?= asset('css/login.css') ?>">
        <link rel="stylesheet" href="<?= asset('css/products.css') ?>">
        <link rel="stylesheet" href="<?= asset('css/navbar.css') ?>">
        <title>Ajout de produit</title>
    </head>
    <body class="products-page">
        <?= view('partials.navbar')->render() ?>
        <main class="product-card">
            <h1>Ajouter un produit</h1>
            <p><a href="/produits">Voir la liste des produits</a></p>
            <form id="formAjoutProduit" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="type_p">Type de produit</label>
                    <select id="type_p" name="type_p" required>
                        <option value="" disabled selected>Choisir un type</option>
                        <?php foreach ($categories as $categorie): ?>
                            <option value="<?= htmlspecialchars($categorie) ?>"><?= htmlspecialchars($categorie) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="designation_p">Désignation</label>
                    <input type="text" id="designation_p" name="designation_p" required maxlength="255">
                </div>

                <div class="form-group">
                    <label for="prix_ht">Prix HT (€)</label>
                    <input type="number" step="0.01" id="prix_ht" name="prix_ht" required min="0">
                </div>

                <div class="form-group">
                    <label for="ppromo">Promotion (%)</label>
                    <input type="number" id="ppromo" name="ppromo" min="1" max="99"
                           placeholder="Laisser vide si aucune promotion">
                </div>

                <div class="form-group">
                    <label for="stock_p">Stock initial</label>
                    <input type="number" id="stock_p" name="stock_p" value="0" min="0">
                </div>

                <div class="form-group">
                    <label for="date_in">Date d'entrée</label>
                    <input type="date" id="date_in" name="date_in" required>
                </div>

                <div class="form-group">
                    <label for="image">Image du produit</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
                    <small>JPG, PNG ou WebP — 2 Mo maximum. Sans image, un visuel générique est affiché.</small>
                </div>

                <button type="submit">Ajouter le produit</button>
            </form>

            <div id="feedbackMessage" class="feedback" role="status" aria-live="polite"></div>
        </main>

        <script>
            const form = document.getElementById('formAjoutProduit');
            const feedback = document.getElementById('feedbackMessage');
            const submitButton = form.querySelector('button[type="submit"]');

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                feedback.textContent = '';
                feedback.setAttribute('role', 'status');
                submitButton.disabled = true;

                const formData = new FormData(form);
                formData.set('stock_p', form.elements.stock_p.value || 0);

                try {
                    const response = await fetch('/api/produits-form', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: formData
                    });
                    const responseText = await response.text();
                    const data = responseText ? JSON.parse(responseText) : {};

                    if (!response.ok) {
                        const errors = data.errors
                            ? Object.values(data.errors).flat().join(' ')
                            : '';
                        const violations = data.violations
                            ? data.violations.map((violation) => violation.message).join(' ')
                            : '';

                        feedback.textContent = [errors, violations, data.detail, data.message]
                            .filter(Boolean)
                            .join(' ') || `L'ajout a échoué (erreur ${response.status}).`;
                        feedback.setAttribute('role', 'alert');
                        return;
                    }

                    feedback.textContent = 'Produit ajouté avec succès.';
                    form.reset();
                } catch (error) {
                    feedback.textContent = error instanceof SyntaxError
                        ? 'Le serveur a renvoyé une réponse illisible.'
                        : 'Impossible de contacter le serveur. Vérifie ta connexion et réessaie.';
                    feedback.setAttribute('role', 'alert');
                } finally {
                    submitButton.disabled = false;
                }
            });
        </script>
    </body>
</html>
