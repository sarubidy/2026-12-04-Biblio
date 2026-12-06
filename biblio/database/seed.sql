-- =====================================================
-- DONNÉES DE TEST pour ÉchangeTroc
-- Exécuter après schema.sql
-- =====================================================

-- Rôles
INSERT INTO roles (id, nom_role) VALUES (1, 'utilisateur') ON CONFLICT (id) DO NOTHING;
INSERT INTO roles (id, nom_role) VALUES (2, 'admin') ON CONFLICT (id) DO NOTHING;

-- Catégories
INSERT INTO categories (id, nom) VALUES (1, 'Informatique') ON CONFLICT (id) DO NOTHING;
INSERT INTO categories (id, nom) VALUES (2, 'Véhicules') ON CONFLICT (id) DO NOTHING;
INSERT INTO categories (id, nom) VALUES (3, 'Loisirs') ON CONFLICT (id) DO NOTHING;

-- Status d'objet
INSERT INTO status_objet (id, nom) VALUES (1, 'Disponible') ON CONFLICT (id) DO NOTHING;
INSERT INTO status_objet (id, nom) VALUES (2, 'En échange') ON CONFLICT (id) DO NOTHING;
INSERT INTO status_objet (id, nom) VALUES (3, 'Échangé') ON CONFLICT (id) DO NOTHING;

-- Utilisateurs de test (mots de passe en clair pour les tests)
INSERT INTO users (id, nom, prenom, email, password_hash, telephone, role_id)
VALUES 
    (1, 'Belkacem', 'Karim', 'karim.b@email.com', 'karim123', '0555123456', 1),
    (2, 'Mansouri', 'Yacine', 'yacine.m@email.com', 'yacine123', '0661987654', 1),
    (3, 'Djebbar', 'Amina', 'amina.d@email.com', 'amina123', '0770456789', 1)
ON CONFLICT (id) DO NOTHING;

-- Objets
-- NOTE: les chemins d'images utilisent BASE_URL dynamiquement côté PHP,
--       ici on stocke le chemin relatif depuis public/
INSERT INTO objet (id, proprio_id, nom, cat_id, status_id, description, prix_estim)
VALUES
    (1, 1, 'Laptop Lenovo IdeaPad', 1, 1, 
     'Ordinateur portable Lenovo IdeaPad en très bon état. Processeur i5, 8Go RAM, 256Go SSD. Idéal pour le travail et les études. Batterie tient 6h.', 
     850000.00),
    (2, 2, 'BMW R1300 GS Adventure', 2, 1, 
     'Moto trail BMW R1300 GS en excellent état, 15000km. Parfaite pour les longues aventures sur route et hors-piste. Entretien à jour, pneus neufs.', 
     45000000.00),
    (3, 3, 'Sac Quechua + Le Seigneur des Anneaux', 3, 2, 
     'Pack aventurier : sac à dos Quechua Arpenaz 20L pour randonnée + roman collector J.R.R. Tolkien "Le Seigneur des Anneaux". Le combo parfait pour l''aventurier littéraire.', 
     120000.00)
ON CONFLICT (id) DO NOTHING;

-- Images des objets
-- On stocke le chemin relatif (BASE_URL sera ajouté côté PHP)
INSERT INTO image_objet (objet_id, nom_image) VALUES
    (1, 'assets/images/i3.jpg'),
    (2, 'assets/images/i4.jpg'),
    (3, 'assets/images/i5.avif'),
    (3, 'assets/images/i2.jpg');

-- Réinitialiser les séquences pour éviter les conflits futurs
SELECT setval('roles_id_seq', (SELECT MAX(id) FROM roles));
SELECT setval('users_id_seq', (SELECT MAX(id) FROM users));
SELECT setval('categories_id_seq', (SELECT MAX(id) FROM categories));
SELECT setval('status_objet_id_seq', (SELECT MAX(id) FROM status_objet));
SELECT setval('objet_id_seq', (SELECT MAX(id) FROM objet));
SELECT setval('image_objet_id_seq', (SELECT MAX(id) FROM image_objet));
