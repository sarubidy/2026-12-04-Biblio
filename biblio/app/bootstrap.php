<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/services/I18n.php';



Flight::register('db', 'PDO', [
    'sqlite:' . DB_PATH,
    null,
    null,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,


        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
], function ($pdo) {
    $pdo->exec('PRAGMA foreign_keys = ON;');

    // Migration légère pour les bases SQLite déjà installées.
    $columns = $pdo->query('PRAGMA table_info(produit)')->fetchAll(PDO::FETCH_COLUMN, 1);
    if (!in_array('prix_achat', $columns, true)) {
        $pdo->exec('ALTER TABLE produit ADD COLUMN prix_achat DECIMAL(12,2) NOT NULL DEFAULT 0 CHECK (prix_achat >= 0)');
    }
    if (!in_array('prix_vente', $columns, true)) {
        $pdo->exec('ALTER TABLE produit ADD COLUMN prix_vente DECIMAL(12,2) NOT NULL DEFAULT 0 CHECK (prix_vente >= 0)');
    }
    if (!in_array('deleted_at', $columns, true)) {
        $pdo->exec('ALTER TABLE produit ADD COLUMN deleted_at DATETIME NULL DEFAULT NULL');
    }

    $pdo->exec("CREATE TABLE IF NOT EXISTS corbeille_journal (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        produit_id INTEGER,
        produit_nom VARCHAR(150) NOT NULL,
        action VARCHAR(30) NOT NULL CHECK (action IN ('restauration', 'suppression_definitive')),
        acteur_id INTEGER,
        acteur_nom VARCHAR(150) NOT NULL,
        date_action DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    )");
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_corbeille_journal_date ON corbeille_journal(date_action DESC)');
    $pdo->exec('CREATE TABLE IF NOT EXISTS parametre (cle VARCHAR(100) PRIMARY KEY, valeur VARCHAR(255) NOT NULL)');
    $pdo->exec("INSERT OR IGNORE INTO parametre (cle, valeur) VALUES ('stock_bas_seuil', '5')");
    $pdo->exec("CREATE TABLE IF NOT EXISTS user_preference (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        membre_id INTEGER NOT NULL,
        cle VARCHAR(100) NOT NULL,
        valeur TEXT NOT NULL,
        date_modification DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE (membre_id, cle),
        FOREIGN KEY (membre_id) REFERENCES membre(id) ON DELETE CASCADE
    )");
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_user_preference_membre ON user_preference(membre_id)');

    $commandeColumns = $pdo->query('PRAGMA table_info(commande)')->fetchAll(PDO::FETCH_COLUMN, 1);
    if (!in_array('date_echeance', $commandeColumns, true)) {
        $pdo->exec('ALTER TABLE commande ADD COLUMN date_echeance DATETIME NULL');
        $pdo->exec("UPDATE commande SET date_echeance = datetime(date_commande, '+14 days') WHERE date_echeance IS NULL");
    }

});

Flight::set('flight.views.path', __DIR__ . '/views');

require_once __DIR__ . '/routes.php';
