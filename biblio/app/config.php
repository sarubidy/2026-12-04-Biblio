<?php

<<<<<<< HEAD
define('DB_PATH', __DIR__ . '/../database/biblio.db');
// define('DB_CHARSET', 'utf8');
=======
// Chemin vers la base SQLite (depuis app/ -> ../database/biblio.sqlite)
define('DB_PATH', __DIR__ . '/../database/biblio.sqlite');
>>>>>>> origin/Dev

// Base URL pour les assets et les liens (ex: "" ou "/Emprunt_objet")
$baseUrl = rtrim(str_replace('\\', '/', dirname(path: $_SERVER['SCRIPT_NAME'] ?? '/')), '/');
if ($baseUrl === '/') {
    $baseUrl = '';
}
define('BASE_URL', $baseUrl);
# path: $_SERVER['SCRIPT_NAME'] ?? '/':récupère le chemin d'accès au script PHP actuel depuis la racine du document web (par exemple, /myproject/index.php)
# dirname : extrait le répertoire le nom 
# str_replace('\\', '/', ...) remplace les antislashes (\) par des slashes (/). C'est indispensable pour que le code fonctionne de la même manière sur Windows et Linux
# rtrim(..., '/') enlève un éventuel slash à la fin pour éviter d'avoir des doubles slashes plus tard (ex: /mon-projet/ devient /mon-projet)
# if ($baseUrl === '/') s'assure que si votre site est à la racine du domaine (ex: https://monsite.com), la variable $baseUrl reste vide ('') au lieu d'être un simple slash, ce qui facilite la construction des liens.
