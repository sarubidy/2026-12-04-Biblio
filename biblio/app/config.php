<?php

// Chemin vers la base SQLite (depuis app/ -> ../database/biblio.sqlite)
define('DB_PATH', __DIR__ . '/../database/biblio.sqlite');

// Base URL pour les assets et les liens
$baseUrl = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
if ($baseUrl === '/') {
    $baseUrl = '';
}
define('BASE_URL', $baseUrl);

