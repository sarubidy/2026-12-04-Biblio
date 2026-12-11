-- Migration : ajout de la suppression logique (deleted_at)
-- À exécuter une seule fois sur une base créée avant le 2026-12-11.
-- Une base recréée avec schema.sql contient déjà ces colonnes : ne pas relancer.
--
-- Utilisation :
--   sqlite3 database/biblio.sqlite < database/migration_2026-12-11_deleted_at.sql

ALTER TABLE categorie ADD COLUMN deleted_at DATETIME NULL;
ALTER TABLE produit   ADD COLUMN deleted_at DATETIME NULL;
ALTER TABLE membre    ADD COLUMN deleted_at DATETIME NULL;
