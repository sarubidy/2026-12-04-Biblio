-- Migration : table de réinitialisation de mot de passe
-- À exécuter une seule fois sur une base créée avant le 2026-12-11.
-- Une base recréée avec schema.sql contient déjà cette table : ne pas relancer.
--
-- Utilisation :
--   sqlite3 database/biblio.sqlite < database/migration_2026-12-11_password_reset.sql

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
