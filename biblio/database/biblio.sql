PRAGMA foreign_keys = ON;

-- SchÃ©ma actuel de la papeterie (produit, marque, commande, commande_ligne, produit_stock).
-- Suppression logique : produit.deleted_at, categorie.deleted_at et membre.deleted_at.
-- Pour une base existante crÃ©Ã©e avant l'ajout de ces colonnes, exÃ©cuter :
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
    prix_achat DECIMAL(12,2) NOT NULL DEFAULT 0 CHECK (prix_achat >= 0),
    prix_vente DECIMAL(12,2) NOT NULL DEFAULT 0 CHECK (prix_vente >= 0),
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
    date_echeance DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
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
    date_retour DATETIME, -- NULL si non clÃ´turÃ©
    FOREIGN KEY (id_commande) REFERENCES commande(id) ON DELETE CASCADE,
    FOREIGN KEY (id_produit) REFERENCES produit(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS produit_stock (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_produit INTEGER NOT NULL UNIQUE,
    quantite_disponible INTEGER NOT NULL DEFAULT 0,
    FOREIGN KEY (id_produit) REFERENCES produit(id) ON DELETE CASCADE
);

-- RÃ©initialisation de mot de passe : jetons hachÃ©s, Ã  usage unique et expirants.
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

-- VÃ©rification de l'adresse e-mail (inscription et changement d'adresse).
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


CREATE TABLE IF NOT EXISTS user_preference (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    membre_id INTEGER NOT NULL,
    cle VARCHAR(100) NOT NULL,
    valeur TEXT NOT NULL,
    date_modification DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (membre_id, cle),
    FOREIGN KEY (membre_id) REFERENCES membre(id) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_user_preference_membre ON user_preference(membre_id);

CREATE TABLE IF NOT EXISTS corbeille_journal (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    produit_id INTEGER,
    produit_nom VARCHAR(150) NOT NULL,
    action VARCHAR(30) NOT NULL CHECK (action IN ('restauration', 'suppression_definitive')),
    acteur_id INTEGER,
    acteur_nom VARCHAR(150) NOT NULL,
    date_action DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_corbeille_journal_date ON corbeille_journal(date_action DESC);

CREATE TABLE IF NOT EXISTS parametre (cle VARCHAR(100) PRIMARY KEY, valeur VARCHAR(255) NOT NULL);
INSERT OR IGNORE INTO parametre (cle, valeur) VALUES ('stock_bas_seuil', '5');



-- Données initiales de démonstration
PRAGMA foreign_keys = ON;

-- ==========================================
-- JEUX DE DONNÉES (INSERTS) - PAPETERIE
-- ==========================================
-- Suppression logique : les colonnes deleted_at existent dans schema.sql.
-- Les lignes insérées ci-dessous sont actives (deleted_at = NULL par défaut).

INSERT INTO roles (nom) VALUES
    ('utilisateur'),
    ('gestionnaire'),
    ('administrateur');

INSERT INTO marque (nom, prenoms, date_naissance) VALUES
    ('BIC', 'Fournisseur', NULL),
    ('Maped', 'Fournisseur', NULL),
    ('Oxford', 'Fournisseur', NULL);

INSERT INTO categorie (libelle) VALUES
    ('Fournitures scolaires'),
    ('Bureautique'),
    ('Papier & Cahiers');

INSERT INTO produit (nom, prix, prix_achat, prix_vente, id_marque, id_categorie) VALUES
    ('Stylo bille bleu', 500, 300, 500, 1, 1),
    ('Cahier 200 pages', 2500, 1800, 2500, 3, 3),
    ('Règle 30cm', 800, 400, 800, 2, 1),
    ('Ramette A4 500 feuilles', 22000, 18000, 22000, 3, 2);

-- Mot de passe par défaut pour les comptes de test : password123
-- Rôles du projet : Visiteur (non connecté), Utilisateur, Gestionnaire, Administrateur
INSERT INTO membre (nom, prenoms, date_naissance, email, password_hash, telephone, role_id, email_verified_at) VALUES
    ('Andria', 'Toky', '2003-02-14', 'toky@example.com', '$2y$10$Fbj6XiFHP46WT29zV2ijXugvjAJ/52NP/fVTxhHEDVlBdVbFfrt3.', '0345267648', 1, datetime('now','localtime')),
    ('Rabe', 'Mialy', '2004-09-30', 'mialy@example.com', '$2y$10$Fbj6XiFHP46WT29zV2ijXugvjAJ/52NP/fVTxhHEDVlBdVbFfrt3.', '0329159051', 3, datetime('now','localtime')),
    ('Rakoto', 'Nivo', '1998-06-10', 'nivo@example.com', '$2y$10$Fbj6XiFHP46WT29zV2ijXugvjAJ/52NP/fVTxhHEDVlBdVbFfrt3.', '0341111111', 1, datetime('now','localtime')),
    ('Rasoa', 'Lina', '1995-01-25', 'lina@example.com', '$2y$10$Fbj6XiFHP46WT29zV2ijXugvjAJ/52NP/fVTxhHEDVlBdVbFfrt3.', '0342222222', 2, datetime('now','localtime'));

-- Commande 1 : Toky (draft/validated historique) - 2 produits
INSERT INTO commande (date_commande, date_echeance, id_membre, nombre_produits, statut, total) VALUES
    ('2026-12-01 10:15:00', '2026-12-15 10:15:00', 1, 2, 'validated', 3000);

INSERT INTO commande_ligne (id_commande, id_produit, unit_price, quantite, date_retour) VALUES
    (1, 1, 500, 1, '2026-12-05 14:30:00'),
    (1, 2, 2500, 1, NULL);

-- Commande 2 : Mialy - 1 produit
INSERT INTO commande (date_commande, date_echeance, id_membre, nombre_produits, statut, total) VALUES
    ('2026-12-20 09:00:00', '2027-01-03 09:00:00', 2, 1, 'draft', 800);

INSERT INTO commande_ligne (id_commande, id_produit, unit_price, quantite, date_retour) VALUES
    (2, 3, 800, 1, NULL);

-- Stock disponible aligné avec les mouvements en cours
INSERT INTO produit_stock (id_produit, quantite_disponible) VALUES
    (1, 50),
    (2, 20), -- 1 sorti
    (3, 15), -- 1 sorti
    (4, 10);
