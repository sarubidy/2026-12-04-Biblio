PRAGMA foreign_keys = ON;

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
    libelle VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(150) NOT NULL,
    prix_achat DECIMAL(12,2) NOT NULL DEFAULT 0 CHECK (prix_achat >= 0),
    prix_vente DECIMAL(12,2) NOT NULL DEFAULT 0 CHECK (prix_vente >= 0),
    deleted_at DATETIME NULL DEFAULT NULL,
    id_marque INTEGER NOT NULL,
    id_categorie INTEGER NOT NULL,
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
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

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

CREATE TABLE IF NOT EXISTS commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date_commande DATETIME NOT NULL,
    date_echeance DATETIME NOT NULL,
    id_membre INTEGER NOT NULL,
    nombre_produits INTEGER NOT NULL DEFAULT 0,
    FOREIGN KEY (id_membre) REFERENCES membre(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS commande_ligne (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_commande INTEGER NOT NULL,
    id_produit INTEGER NOT NULL,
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

-- Journal d'audit indépendant des produits afin de conserver les événements
-- même après leur suppression définitive.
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

CREATE TABLE IF NOT EXISTS parametre (
    cle VARCHAR(100) PRIMARY KEY,
    valeur VARCHAR(255) NOT NULL
);

INSERT OR IGNORE INTO parametre (cle, valeur) VALUES ('stock_bas_seuil', '5');
