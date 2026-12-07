# M1 Shop — Fil rouge Programmation Web (M1 INRA1)

Application e-commerce pédagogique en **Laravel 13 / PHP 8.3+** : authentification, backoffice produits/utilisateurs, boutique, panier et commande fictive.

## Stack

- Laravel 13, PHP 8.3+, MySQL 8.4 (Docker), API Platform 5
- Authentification par session + middleware `auth` / `admin`
- Vues Blade/PHP, CSS dans `public/css`, JavaScript vanilla
- PHPUnit, Faker

## Installation

```bash
composer install
npm install && npm run build   # optionnel
docker compose up -d
cp .env.example .env
php artisan key:generate
```

Configurer la base dans `.env` :

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=2026_m1
DB_USERNAME=laravel
DB_PASSWORD=laravel
```

Puis :

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

- Application : http://127.0.0.1:8000
- Documentation API : http://127.0.0.1:8000/api/docs
- Health check : http://127.0.0.1:8000/up

**Compte admin** créé par le seeder : `admin` / `Password1`.

Le seeder est idempotent : il ne duplique pas les données et ne crée les 20 produits Faker que si la table `produit` est vide. Les clients s'inscrivent via `/register`.

## Fonctionnalités

### Authentification

- Login, inscription, déconnexion ; mots de passe hachés.
- Rôles `client` / `admin`, backoffice réservé aux admins.
- Redirection après connexion : admin → `/produits`, client → `/boutique`.

### Produits

- CRUD backoffice : `/produits`, `/addProduct`, `/produits/{id_p}/edit`.
- Upload d'image (JPEG/PNG/WebP, 2 Mo max) avec image par défaut.
- Catégories lues dans `resources/data/categories.json`.
- Promotion `ppromo` (1–99 %) et prix final calculé.
- Historique des prix à la création et à chaque changement de prix/promo.
- Filtre par type et tri par nom ou prix.

### Boutique et commandes

- `/boutique` : produits en stock, filtres/tri, panier dans le `localStorage`.
- Checkout fictif avec carte, TVA 20 %, livraison 4,99 € et total TTC.
- Stock vérifié et décrémenté dans une transaction ; annulation = remise en stock.
- `/mes-commandes` : commandes du client connecté.

### API et sécurité

- API Platform : `GET /api/produits`, `GET /api/produits/{id_p}`, filtre `?typeP=`, docs `/api/docs`.
- `POST /api/produits-form` : création produit réservée aux admins (session + CSRF).
- Tunnel de vente : `POST /api/vente`, `PUT /api/vente/{id}/confirmer`, `DELETE /api/vente/{id}`.
- `User` non exposé : `/api/users` renvoie `404`.
- Prix et stocks recalculés côté serveur ; les données de carte ne sont pas stockées.

## Routes utiles

| Routes web | Accès |
|---|---|
| `/`, `/register` | public |
| `/boutique`, `/mes-commandes` | auth |
| `/produits`, `/addProduct`, `/admin/users` | auth + admin |

| Routes API | Accès |
|---|---|
| `POST /api/login`, `POST /api/logout` | session + CSRF |
| `POST /api/register` | public |
| `POST /api/produits-form` | admin + CSRF |
| `GET /api/produits[...]` | public |
| `POST /api/vente`, `GET/DELETE /api/vente/{id}`, `PUT /api/vente/{id}/confirmer` | auth + CSRF |

## Règles métier

```text
prix_final = ppromo ? prix_ht × (1 − ppromo / 100) : prix_ht
total_ht   = Σ(prix_final × quantité)
total_ttc  = total_ht + TVA 20 % + 4,99 €
```

Statuts d'une commande : `en_attente` → `confirmee` ou `annulee`.

## Tests

```bash
php artisan test
php artisan route:list
```

Les tests actuels sont les exemples PHPUnit. Vérification manuelle conseillée : connexion admin, ajout d'un produit avec image/promo, modification du prix (historique), puis commande côté client.

## Limites

- Paiement fictif, aucune transaction réelle.
- Pas encore de tests métier, Dusk/Selenium.
- Pas de sitemap ni de métadonnées SEO avancées ; `robots.txt` autorise tout.
- API produits en lecture seule.
- Authentification par session ; Sanctum n'est pas utilisé.
- `.env.example` est en SQLite : le passer en MySQL pour Docker.
- `resources/views/vente.blade.php` est conservée mais la route `/vente` redirige vers `/boutique`.
