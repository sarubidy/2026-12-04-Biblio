PRAGMA foreign_keys = ON;

-- Schéma actuel de la papeterie (produit, marque, commande, commande_ligne, produit_stock).
-- Suppression logique : produit.deleted_at, categorie.deleted_at et membre.deleted_at.
-- Pour une base existante créée avant l'ajout de ces colonnes, exécuter :
--   database/migration_2026-12-11_deleted_at.sql

CREATE TABLE IF NOT EXISTS roles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS marque (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(50) NOT NULL,
    prenoms VARCHAR(50),
    date_naissance DATE
);

CREATE TABLE IF NOT EXISTS categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle VARCHAR(50) NOT NULL UNIQUE,
    deleted_at DATETIME NULL
);

CREATE TABLE IF NOT EXISTS produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(150) NOT NULL,
    prix REAL NOT NULL DEFAULT 0,
    id_marque INTEGER NOT NULL,
    id_categorie INTEGER NOT NULL,
    deleted_at DATETIME NULL,
    FOREIGN KEY (id_marque) REFERENCES marque(id) ON DELETE CASCADE,
    FOREIGN KEY (id_categorie) REFERENCES categorie(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS membre (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(50) NOT NULL,
    prenoms VARCHAR(50),
    date_naissance DATE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    telephone VARCHAR(50) NOT NULL,
    role_id INTEGER NOT NULL DEFAULT 1,
    deleted_at DATETIME NULL,
    email_verified_at DATETIME NULL,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

CREATE TABLE IF NOT EXISTS commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date_commande DATETIME NOT NULL,
    id_membre INTEGER NOT NULL,
    nombre_produits INTEGER NOT NULL DEFAULT 0,
    statut VARCHAR(20) NOT NULL DEFAULT 'draft',
    total REAL NOT NULL DEFAULT 0,
    FOREIGN KEY (id_membre) REFERENCES membre(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS commande_ligne (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_commande INTEGER NOT NULL,
    id_produit INTEGER NOT NULL,
    unit_price REAL NOT NULL DEFAULT 0,
    quantite INTEGER NOT NULL DEFAULT 1,
    date_retour DATETIME, -- NULL si non clôturé
    FOREIGN KEY (id_commande) REFERENCES commande(id) ON DELETE CASCADE,
    FOREIGN KEY (id_produit) REFERENCES produit(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS produit_stock (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_produit INTEGER NOT NULL UNIQUE,
    quantite_disponible INTEGER NOT NULL DEFAULT 0,
    FOREIGN KEY (id_produit) REFERENCES produit(id) ON DELETE CASCADE
);

-- Réinitialisation de mot de passe : jetons hachés, à usage unique et expirants.
CREATE TABLE IF NOT EXISTS password_reset (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_membre INTEGER,
    email VARCHAR(150) NOT NULL,
    token_hash VARCHAR(64),
    expires_at DATETIME,
    used_at DATETIME,
    created_at DATETIME NOT NULL,
    ip VARCHAR(45),
    FOREIGN KEY (id_membre) REFERENCES membre(id) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_password_reset_email ON password_reset(email, created_at);
CREATE INDEX IF NOT EXISTS idx_password_reset_token ON password_reset(token_hash);
CREATE INDEX IF NOT EXISTS idx_password_reset_ip ON password_reset(ip, created_at);

-- Vérification de l'adresse e-mail (inscription et changement d'adresse).
CREATE TABLE IF NOT EXISTS email_verification (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_membre INTEGER NOT NULL,
    email VARCHAR(150) NOT NULL,
    token_hash VARCHAR(64) NOT NULL,
    purpose VARCHAR(20) NOT NULL, -- 'registration' ou 'change'
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL,
    created_at DATETIME NOT NULL,
    ip VARCHAR(45),
    FOREIGN KEY (id_membre) REFERENCES membre(id) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_email_verification_token ON email_verification(token_hash);
CREATE INDEX IF NOT EXISTS idx_email_verification_member ON email_verification(id_membre, purpose, created_at);
