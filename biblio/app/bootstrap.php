<?php
require_once __DIR__ . '/config.php';

// changer le nom de base ici 

Flight::register('db', 'PDO', [
    'sqlite:' . DB_PATH,
    null,
    null,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
], function (PDO $pdo) {
    $pdo->exec('PRAGMA foreign_keys = ON'); // SQLite l'ignore sinon
});

Flight::set('flight.views.path', __DIR__ . '/views');

require_once __DIR__ . '/routes.php';
