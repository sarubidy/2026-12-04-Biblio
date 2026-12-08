PRAGMA foreign_keys = ON;

-- ==========================================
-- JEUX DE DONNÉES (INSERTS)
-- ==========================================

INSERT INTO roles (nom) VALUES
    ('utilisateur'),
    ('gestionnaire'),
    ('administrateur');

INSERT INTO auteur (nom, prenoms, date_naissance) VALUES
    ('Randria', 'Hery', '1985-04-12'),
    ('Rakoto', 'Soa', '1990-11-23'),
    ('Martin', 'Claire', '1978-07-02');

INSERT INTO categorie (libelle) VALUES
    ('Informatique'),
    ('Littérature'),
    ('Sciences');

INSERT INTO livre (titre, id_auteur, id_categorie) VALUES
    ('Introduction à PHP et SQLite', 1, 1),
    ('Les Chemins des Hautes Terres', 2, 2),
    ('Algorithmique et Structures', 1, 1),
    ('Physique Fondamentale', 3, 3);

-- Mot de passe par défaut pour les comptes de test : password123
-- Rôles du projet : Visiteur (non connecté), Utilisateur, Gestionnaire, Administrateur
INSERT INTO membre (nom, prenoms, date_naissance, email, password_hash, telephone, role_id) VALUES
    ('Andria', 'Toky', '2003-02-14', 'toky@example.com', '$2y$10$Fbj6XiFHP46WT29zV2ijXugvjAJ/52NP/fVTxhHEDVlBdVbFfrt3.', '0345267648', 1),
    ('Rabe', 'Mialy', '2004-09-30', 'mialy@example.com', '$2y$10$Fbj6XiFHP46WT29zV2ijXugvjAJ/52NP/fVTxhHEDVlBdVbFfrt3.', '0329159051', 3),
    ('Rakoto', 'Nivo', '1998-06-10', 'nivo@example.com', '$2y$10$Fbj6XiFHP46WT29zV2ijXugvjAJ/52NP/fVTxhHEDVlBdVbFfrt3.', '0341111111', 1),
    ('Rasoa', 'Lina', '1995-01-25', 'lina@example.com', '$2y$10$Fbj6XiFHP46WT29zV2ijXugvjAJ/52NP/fVTxhHEDVlBdVbFfrt3.', '0342222222', 2);

-- Emprunt 1 : Toky emprunte 2 livres le 2026-12-01 (1 rendu le 2026-12-05, 1 encore dehors)
INSERT INTO emprunt (date_emprunt, id_membre, nombre_livre) VALUES
    ('2026-12-01 10:15:00', 1, 2);

INSERT INTO emprunt_fille (id_emprunt, id_livre, date_retour) VALUES
    (1, 1, '2026-12-05 14:30:00'),
    (1, 2, NULL);

-- Emprunt 2 : Mialy emprunte 1 livre le 2026-12-06 (pas encore rendu)
INSERT INTO emprunt (date_emprunt, id_membre, nombre_livre) VALUES
    ('2026-12-06 09:00:00', 2, 1);

INSERT INTO emprunt_fille (id_emprunt, id_livre, date_retour) VALUES
    (2, 3, NULL);

-- Stock disponible aligné avec les emprunts en cours
INSERT INTO livre_dispo (id_livre, nombre_livre_disponible) VALUES
    (1, 5),
    (2, 2), -- 1 exemplaire sorti chez Toky
    (3, 3), -- 1 exemplaire sorti chez Mialy
    (4, 4);
