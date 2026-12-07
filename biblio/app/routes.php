<?php

require_once __DIR__ . '/services/AuthGuard.php';
require_once __DIR__ . '/repositories/LivreRepository.php';
require_once __DIR__ . '/controllers/LivreController.php';

use App\Controllers\LivreController;
use App\Services\AuthGuard;

Flight::route('GET /', [LivreController::class, 'index']);
Flight::route('GET /livres', [LivreController::class, 'index']);
Flight::route('GET /livres/@id', [LivreController::class, 'show']);

// Gestion propre des routes inexistantes (404)
Flight::map('notFound', function () {
    $user = AuthGuard::currentUser();
    Flight::response()->status(404);
    Flight::render('404', [
        'baseUrl' => BASE_URL,
        'user' => $user,
    ]);
});