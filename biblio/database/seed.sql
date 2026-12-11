PRAGMA foreign_keys = ON;

-- ==========================================
-- JEUX DE DONNÉES (INSERTS) - PAPETERIE
-- ==========================================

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

INSERT INTO produit (nom, prix_achat, prix_vente, id_marque, id_categorie) VALUES
    ('Stylo bille bleu', 1000, 1500, 1, 1),
    ('Cahier 200 pages', 5000, 7000, 3, 3),
    ('Règle 30cm', 2000, 3000, 2, 1),
    ('Ramette A4 500 feuilles', 25000, 32000, 3, 2);

-- Mot de passe par défaut pour les comptes de test : password123
-- Rôles du projet : Visiteur (non connecté), Utilisateur, Gestionnaire, Administrateur
INSERT INTO membre (nom, prenoms, date_naissance, email, password_hash, telephone, role_id) VALUES
    ('Andria', 'Toky', '2003-02-14', 'toky@example.com', '$2y$10$Fbj6XiFHP46WT29zV2ijXugvjAJ/52NP/fVTxhHEDVlBdVbFfrt3.', '0345267648', 1),
    ('Rabe', 'Mialy', '2004-09-30', 'mialy@example.com', '$2y$10$Fbj6XiFHP46WT29zV2ijXugvjAJ/52NP/fVTxhHEDVlBdVbFfrt3.', '0329159051', 3),
    ('Rakoto', 'Nivo', '1998-06-10', 'nivo@example.com', '$2y$10$Fbj6XiFHP46WT29zV2ijXugvjAJ/52NP/fVTxhHEDVlBdVbFfrt3.', '0341111111', 1),
    ('Rasoa', 'Lina', '1995-01-25', 'lina@example.com', '$2y$10$Fbj6XiFHP46WT29zV2ijXugvjAJ/52NP/fVTxhHEDVlBdVbFfrt3.', '0342222222', 2);

-- Commande 1 : Toky prend 2 produits le 2026-12-01 (1 clôturé le 2026-12-05, 1 en cours)
INSERT INTO commande (date_commande, date_echeance, id_membre, nombre_produits) VALUES
    ('2026-12-01 10:15:00', '2026-12-15 10:15:00', 1, 2);

INSERT INTO commande_ligne (id_commande, id_produit, date_retour) VALUES
    (1, 1, '2026-12-05 14:30:00'),
    (1, 2, NULL);

-- Commande 2 : Mialy prend 1 produit le 2026-12-06 (en cours)
INSERT INTO commande (date_commande, date_echeance, id_membre, nombre_produits) VALUES
    ('2026-12-06 09:00:00', '2026-12-20 09:00:00', 2, 1);

INSERT INTO commande_ligne (id_commande, id_produit, date_retour) VALUES
    (2, 3, NULL);

-- Stock disponible aligné avec les mouvements en cours
INSERT INTO produit_stock (id_produit, quantite_disponible) VALUES
    (1, 50),
    (2, 20), -- 1 sorti
    (3, 15), -- 1 sorti
    (4, 10);


ALTER TABLE produit ADD COLUMN prix_achat DECIMAL(12,2);
ALTER TABLE produit ADD COLUMN prix_vente DECIMAL(12,2);

UPDATE produit SET prix_achat = 1000  WHERE id = 1;
UPDATE produit SET prix_achat = 5000  WHERE id = 2;
UPDATE produit SET prix_achat = 2000  WHERE id = 3;
UPDATE produit SET prix_achat = 25000  WHERE id = 4;

UPDATE produit SET prix_vente = 1500  WHERE id = 1;
UPDATE produit SET prix_vente = 7000  WHERE id = 2;
UPDATE produit SET prix_vente = 3000  WHERE id = 3;
UPDATE produit SET prix_vente = 32000  WHERE id = 4;
