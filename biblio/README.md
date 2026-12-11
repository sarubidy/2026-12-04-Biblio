# Papeterie — Gestion de papeterie (Flight PHP + SQLite)

Application web PHP (Flight) pour gérer une papeterie : authentification, rôles, gestion des clients/membres, catalogue de produits/fournitures et catégories, commandes/mouvements de stock, tableau de bord et profil utilisateur.

## Prérequis

- PHP 8.1+ (avec extensions `pdo_sqlite` et `sqlite3`)
- SQLite3 (CLI) pour recréer ou migrer la base
- Composer (si le dossier `vendor/` n'est pas présent)

## Installation

```bash
cd biblio
composer install
```

> Si `vendor/` est déjà présent, cette étape peut être sautée.

## Base de données (SQLite)

La base utilisée par l'application est : `database/biblio.sqlite`.

### Recréer la base à partir de zéro

```bash
rm -f database/biblio.sqlite
sqlite3 database/biblio.sqlite < database/schema.sql
sqlite3 database/biblio.sqlite < database/seed.sql
```

### Mettre à jour une base existante (suppression logique)

Les bases créées avant l'ajout de `deleted_at` doivent être migrées une seule fois :

```bash
sqlite3 database/biblio.sqlite < database/migration_2026-12-11_deleted_at.sql
```

> Une base recréée avec `schema.sql` contient déjà les colonnes `deleted_at` : ne pas relancer la migration.

### Mettre à jour une base existante (réinitialisation de mot de passe)

```bash
sqlite3 database/biblio.sqlite < database/migration_2026-12-11_password_reset.sql
```

> Une base recréée avec `schema.sql` contient déjà la table `password_reset` : ne pas relancer la migration.

### Mettre à jour une base existante (vérification de l'adresse e-mail)

```bash
sqlite3 database/biblio.sqlite < database/migration_2026-12-11_email_verification.sql
```

> Une base recréée avec `schema.sql` contient déjà `email_verified_at` et la table `email_verification` : ne pas relancer la migration.
> La migration marque les comptes existants comme déjà vérifiés pour ne pas les bloquer.

Fichiers SQL :

- `database/schema.sql` : structure des tables (avec `deleted_at` sur `produit`, `categorie` et `membre`, et `email_verified_at` sur `membre`)
- `database/seed.sql` : données de test (rôles, membres, produits, catégories, mouvements)
- `database/migration_2026-12-11_deleted_at.sql` : migration pour les anciennes bases
- `database/migration_2026-12-11_password_reset.sql` : ajout de la table des jetons de réinitialisation
- `database/migration_2026-12-11_email_verification.sql` : ajout de `email_verified_at` et de la table des jetons de vérification
- `database/2026-12-07-Biblio.sql` : ancien schéma « livres/emprunts », conservé pour historique et **non utilisé** par l'application actuelle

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
| Utilisateur | `nivo@example.com` | `password123` |

## Fonctionnalités

- **Authentification** : inscription, connexion, déconnexion (mots de passe hachés avec `password_hash` / `password_verify`)
- **Mot de passe oublié** :
  - page de demande : `/forgot-password`
  - jeton aléatoire stocké **haché** (SHA-256), valable **30 minutes**
  - lien de réinitialisation envoyé de façon **simulée** dans `misc/password_resets.log` (aucun SMTP requis)
  - page de saisie du nouveau mot de passe : `/reset-password?token=...`
  - jeton à **usage unique** : marqué `used_at` puis tous les autres jetons du compte sont invalidés
  - même message affiché que le compte existe ou non (pas d'énumération des comptes)
  - limite de **3 demandes par e-mail** et **10 par IP** sur 15 minutes
- **Vérification de l'adresse e-mail** :
  - champ `email_verified_at` sur `membre`
  - lien envoyé de façon **simulée** à l'inscription dans `misc/email_verifications.log`
  - jeton haché (SHA-256), valable **24 heures** et à **usage unique**
  - connexion **bloquée** tant que l'adresse n'est pas vérifiée, avec page de renvoi : `/verify-email/resend`
  - changement d'adresse depuis le profil : l'ancienne adresse reste active jusqu'à la confirmation de la nouvelle
  - les comptes existants et les comptes créés par un administrateur sont considérés comme vérifiés
- **Inscription / mot de passe oublié** : pages dédiées (`/register`, `/forgot-password`)
- **Rôles & protection des routes** :
  - Visiteur (non connecté)
  - Utilisateur
  - Gestionnaire
  - Administrateur
- **Catalogue** : recherche, tri, filtres (catégorie, marque/fournisseur, disponibilité) et pagination côté serveur
- **Commandes / mouvements de stock** :
  - création multi-lignes, calcul automatique du total
  - modification des lignes tant que la commande est en brouillon
  - changements de statut contrôlés côté serveur
  - un utilisateur ne voit que ses propres commandes ; gestionnaire/administrateur voit tout
- **Produits & catégories (gestionnaire+)** : liste, ajout, modification, suppression logique
- **Suppression logique (`deleted_at`)** :
  - les listes, recherches et le catalogue ignorent les éléments supprimés
  - la suppression « normale » remplit `deleted_at` (aucune ligne n'est effacée)
  - l'administrateur peut effectuer une **suppression définitive** (« Purger ») uniquement si l'élément n'est plus référencé (commande, produit lié à une catégorie, etc.)
- **Tableau de bord administrateur** (`/admin/dashboard`) :
  - commandes du jour, commandes en attente, commandes sur la période
  - chiffre d'affaires sur 7 / 30 / 90 / 365 jours
  - graphique d'évolution des commandes (SVG, sans dépendance externe)
  - totaux produits, stock, lignes en cours, membres actifs
- **Profil** (`/profil`) :
  - modification du nom, prénoms et téléphone
  - changement d'e-mail avec confirmation obligatoire sur la nouvelle adresse
  - changement de mot de passe avec vérification de l'ancien mot de passe
  - le rôle n'est jamais modifiable depuis le profil
- **Retours à l'utilisateur** : messages de succès/erreur, confirmations avant suppression, fils d'Ariane sur les pages de commandes

## Routes utiles

- `/` : vitrine (accueil)
- `/produits` : catalogue
- `/register` : inscription
- `/login` : connexion
- `/forgot-password` : demande de réinitialisation
- `/reset-password?token=...` : saisie du nouveau mot de passe
- `/verify-email?token=...` : confirmation d'une adresse e-mail
- `/verify-email/resend` : renvoi du lien de vérification
- `/logout` : déconnexion
- `/espace` : espace utilisateur connecté
- `/profil` : profil (informations + mot de passe)
- `/commandes` : liste des commandes / mouvements de stock
- `/commandes/create` : nouvelle commande
- `/admin/dashboard` : tableau de bord (administrateur)
- `/admin/membres` : gestion des membres/clients (administrateur)
- `/admin/membres/{id}` : détail d'un membre (administrateur)
- `/gerant/produits` : gestion des produits/fournitures (gestionnaire+)
- `/gerant/categories` : gestion des catégories (gestionnaire+)

## Vérifier la syntaxe PHP

```bash
find app -name '*.php' -print0 | xargs -0 -n1 php -l
```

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
│   ├── routes.php
│   └── routes_biblio.php
├── database/
│   ├── schema.sql
│   ├── seed.sql
│   ├── migration_2026-12-11_deleted_at.sql
│   ├── migration_2026-12-11_password_reset.sql
│   ├── migration_2026-12-11_email_verification.sql
│   └── biblio.sqlite
├── public/
│   └── index.php
└── vendor/
```

## Réinitialisation de mot de passe (envoi simulé)

Aucun serveur SMTP n'est configuré. Lorsqu'une demande est faite sur `/forgot-password`, le lien
de réinitialisation est écrit dans `misc/password_resets.log` (dossier ignoré par Git) :

```text
[2026-12-11 10:00:00] destinataire=mialy@example.com lien=/reset-password?token=...
```

Copiez ce lien dans le navigateur pour arriver sur la page de saisie du nouveau mot de passe.
Le jeton est valable 30 minutes et ne peut être utilisé qu'une seule fois.

## Vérification de l'adresse e-mail (envoi simulé)

À l'inscription, un lien de confirmation est écrit dans `misc/email_verifications.log` :

```text
[2026-12-11 10:00:00] objet=registration destinataire=nouveau@example.com lien=/verify-email?token=...
```

Après un changement d'adresse depuis `/profil`, le lien est également écrit dans ce journal avec
`objet=change`. L'ancienne adresse reste active jusqu'à la confirmation. Le jeton est valable
24 heures et ne peut être utilisé qu'une seule fois.

## Note

La base de données a été refactorée pour le contexte **papeterie** (tables `produit`, `marque`, `commande`, `commande_ligne`, `produit_stock`).
Les routes historiques (`/livres`, `/emprunts`, `/auteurs`, `/gerant/livres`) restent disponibles en alias pour compatibilité.
