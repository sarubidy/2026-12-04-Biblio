-- Migration : vérification de l'adresse e-mail
-- À exécuter une seule fois sur une base créée avant le 2026-12-11.
-- Une base recréée avec schema.sql contient déjà ces éléments : ne pas relancer.
--
-- Utilisation :
--   sqlite3 database/biblio.sqlite < database/migration_2026-12-11_email_verification.sql

ALTER TABLE membre ADD COLUMN email_verified_at DATETIME NULL;

-- Les comptes existants sont considérés comme déjà vérifiés pour ne pas les bloquer.
UPDATE membre SET email_verified_at = datetime('now') WHERE email_verified_at IS NULL;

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
