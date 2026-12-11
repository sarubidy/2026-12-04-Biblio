<?php
require_once __DIR__ . '/config.php';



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

});

Flight::set('flight.views.path', __DIR__ . '/views');

require_once __DIR__ . '/routes.php';
