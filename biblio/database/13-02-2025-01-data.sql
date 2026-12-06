INSERT INTO status_objet (nom) VALUES
('dispo'),
('indispo');


INSERT INTO categories (nom) VALUES
('Electronique'),
('Maison'),
('Vetements');


INSERT INTO users (nom, prenom, email, password_hash, telephone, role_id) VALUES
('Rakoto', 'Hery', 'rakoto@gmail.com', '123456', '+261341234567', 1),
('Rabe', 'Miora', 'rabe@gmail.com', 'password', '+261331112233', 1),
('Andria', 'Tiana', 'andria@gmail.com', 'azerty', '+261320987654', 1),
('Rajaona', 'Faneva', 'faneva@gmail.com', 'test123', '+261340001122', 1),
('Admin', 'System', 'admin@takalo.com', 'admin123', '+261330000000', 2);


INSERT INTO objet (proprio_id, nom, cat_id, status_id, description, prix_estim) VALUES
(1, 'Samsung Galaxy S21', 1, 1, 'Bon etat general', 800.00),
(1, 'Ecouteur Bluetooth', 1, 1, 'Peu utilise', 50.00),

(2, 'Table bois massif', 2, 1, 'Tres solide', 300.00),
(2, 'Chaise moderne', 2, 2, 'Legerement usee', 80.00),

(3, 'Veste cuir noir', 3, 1, 'Taille M', 120.00),
(3, 'Chaussure sport', 3, 2, 'Pointure 42', 90.00),

(4, 'Ordinateur portable HP', 1, 1, '8GB RAM SSD 256GB', 950.00),
(4, 'Lampe salon', 2, 1, 'Style moderne', 40.00),

(5, 'Television LG 42', 1, 2, 'Fonctionne tres bien', 400.00),
(5, 'Canape 3 places', 2, 1, 'Tres confortable', 600.00);


INSERT INTO image_objet (objet_id, nom_image) VALUES
(1, 'samsung_s21.jpg'),
(2, 'ecouteur_bt.jpg'),
(3, 'table_bois.jpg'),
(4, 'chaise_moderne.jpg'),
(5, 'veste_cuir.jpg'),
(6, 'chaussure_sport.jpg'),
(7, 'laptop_hp.jpg'),
(8, 'lampe_salon.jpg'),
(9, 'tv_lg.jpg'),
(10, 'canape_3_places.jpg');


INSERT INTO proposition (id_prop, id_dest, id_prop_user, id_dest_user) VALUES
-- 1. Rakoto (User 1) offers his Samsung (Obj 1) to Rabe (User 2) for her Table (Obj 3)
(1, 3, 1, 2),

-- 2. Rabe (User 2) offers her Table (Obj 3) to Andria (User 3) for his Veste (Obj 5)
(3, 5, 2, 3),

-- 3. Andria (User 3) offers his Veste (Obj 5) to Faneva (User 4) for her Laptop (Obj 7)
(5, 7, 3, 4),

-- 4. Faneva (User 4) offers her Lampe (Obj 8) to Rakoto (User 1) for his Ecouteurs (Obj 2)
(8, 2, 4, 1);


-- 1. Transaction between Rakoto (User 1) and Rabe (User 2)
-- Rakoto gives Samsung Galaxy S21 (Obj 1) and receives Table bois massif (Obj 3)
INSERT INTO transaction (id_prop_user, id_dest_user, id_prop, id_dest) 
VALUES (1, 2, 1, 3);

-- 2. Transaction between Andria (User 3) and Faneva (User 4)
-- Andria gives Veste cuir noir (Obj 5) and receives Ordinateur portable HP (Obj 7)
INSERT INTO transaction (id_prop_user, id_dest_user, id_prop, id_dest) 
VALUES (3, 4, 5, 7);
