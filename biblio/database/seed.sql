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

INSERT INTO produit (nom, prix, id_marque, id_categorie) VALUES
    ('Stylo bille bleu', 500, 1, 1),
    ('Cahier 200 pages', 2500, 3, 3),
    ('Règle 30cm', 800, 2, 1),
    ('Ramette A4 500 feuilles', 22000, 3, 2);

-- Mot de passe par défaut pour les comptes de test : password123
-- Rôles du projet : Visiteur (non connecté), Utilisateur, Gestionnaire, Administrateur
INSERT INTO membre (nom, prenoms, date_naissance, email, password_hash, telephone, role_id, email_verified_at) VALUES
    ('Andria', 'Toky', '2003-02-14', 'toky@example.com', '$2y$10$Fbj6XiFHP46WT29zV2ijXugvjAJ/52NP/fVTxhHEDVlBdVbFfrt3.', '0345267648', 1, datetime('now','localtime')),
    ('Rabe', 'Mialy', '2004-09-30', 'mialy@example.com', '$2y$10$Fbj6XiFHP46WT29zV2ijXugvjAJ/52NP/fVTxhHEDVlBdVbFfrt3.', '0329159051', 3, datetime('now','localtime')),
    ('Rakoto', 'Nivo', '1998-06-10', 'nivo@example.com', '$2y$10$Fbj6XiFHP46WT29zV2ijXugvjAJ/52NP/fVTxhHEDVlBdVbFfrt3.', '0341111111', 1, datetime('now','localtime')),
    ('Rasoa', 'Lina', '1995-01-25', 'lina@example.com', '$2y$10$Fbj6XiFHP46WT29zV2ijXugvjAJ/52NP/fVTxhHEDVlBdVbFfrt3.', '0342222222', 2, datetime('now','localtime'));

-- Commande 1 : Toky (draft/validated historique) - 2 produits
INSERT INTO commande (date_commande, id_membre, nombre_produits, statut, total) VALUES
    ('2026-12-01 10:15:00', 1, 2, 'validated', 3000);

INSERT INTO commande_ligne (id_commande, id_produit, unit_price, quantite, date_retour) VALUES
    (1, 1, 500, 1, '2026-12-05 14:30:00'),
    (1, 2, 2500, 1, NULL);

-- Commande 2 : Mialy - 1 produit
INSERT INTO commande (date_commande, id_membre, nombre_produits, statut, total) VALUES
    ('2026-12-06 09:00:00', 2, 1, 'draft', 800);

INSERT INTO commande_ligne (id_commande, id_produit, unit_price, quantite, date_retour) VALUES
    (2, 3, 800, 1, NULL);

-- Stock disponible aligné avec les mouvements en cours
INSERT INTO produit_stock (id_produit, quantite_disponible) VALUES
    (1, 50),
    (2, 20), -- 1 sorti
    (3, 15), -- 1 sorti
    (4, 10);
