# Papeterie — Gestion de papeterie (Flight PHP + SQLite)

Application web PHP (Flight) pour gérer une papeterie : authentification, rôles, gestion des clients/membres, catalogue de produits/fournitures et catégories, commandes/mouvements de stock.

## Prérequis

- PHP 8.1+ (avec extensions `pdo_sqlite` et `sqlite3`)
- SQLite3 (CLI) pour recréer la base
- Composer (si le dossier `vendor/` n'est pas présent)

## Installation

```bash
cd biblio
composer install
```

> Si `vendor/` est déjà présent, cette étape peut être sautée.

## Base de données (SQLite)

La base utilisée par l'application est : `database/biblio.sqlite`.

Pour la recréer à partir des fichiers fournis :

```bash
rm -f database/biblio.sqlite
sqlite3 database/biblio.sqlite < database/schema.sql
sqlite3 database/biblio.sqlite < database/seed.sql
```

Fichiers SQL :
- `database/schema.sql` : structure des tables
- `database/seed.sql` : données de test (rôles, membres, produits, catégories, mouvements)

## Lancer le projet

Depuis le dossier `biblio/` :

```bash
php -S localhost:8000 -t public
```

Puis ouvrir : [http://localhost:8000](http://localhost:8000)

## Comptes de test (seed)

Mot de passe pour tous les comptes : `password123`

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | `mialy@example.com` | `password123` |
| Gestionnaire | `lina@example.com` | `password123` |
| Utilisateur | `toky@example.com` | `password123` |

## Fonctionnalités

- **Authentification** : inscription, connexion, déconnexion (mots de passe hachés avec `password_hash` / `password_verify`)
- **Rôles & protection des routes** :
  - Visiteur (non connecté)
  - Utilisateur
  - Gestionnaire
  - Administrateur
- **Gestion des membres/clients (admin)** : liste, détail, création, modification, suppression (avec confirmation)
- **Produits & catégories (gestionnaire+)** :
  - Produits/fournitures : liste, ajout, modification, suppression
  - Catégories : liste, ajout, modification, suppression (avec confirmation)
- **Base SQLite** : recréable via `schema.sql` + `seed.sql`

## Routes utiles

- `/` : vitrine (accueil)
- `/register` : inscription
- `/login` : connexion
- `/logout` : déconnexion
- `/espace` : espace utilisateur connecté
- `/admin/membres` : gestion des membres/clients (admin)
- `/admin/membres/{id}` : détail d'un membre (admin)
- `/gerant/livres` : gestion des produits/fournitures (gestionnaire+)
- `/gerant/categories` : gestion des catégories (gestionnaire+)

## Structure du projet

```
biblio/
├── app/
│   ├── controllers/
│   ├── repositories/
│   ├── services/
│   ├── views/
│   ├── bootstrap.php
│   ├── config.php
│   └── routes.php
├── database/
│   ├── schema.sql
│   ├── seed.sql
│   └── biblio.sqlite
├── public/
│   └── index.php
└── vendor/
```

## Note

La base de données a été refactorée pour le contexte **papeterie** (tables `produit`, `marque`, `commande`, `commande_ligne`, `produit_stock`).
Les routes historiques (`/livres`, `/emprunts`, `/auteurs`, `/gerant/livres`) restent disponibles en alias pour compatibilité.
