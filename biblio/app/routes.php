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

// Accueil
Flight::route('GET /', ['LoginController', 'showLogin']);

Flight::route('GET /home', function () {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['user'])) {
        Flight::redirect(BASE_URL . '/');
        return;
    }
    Flight::render('home', ['user' => $_SESSION['user']]);
});

// Login
Flight::route('GET /login', ['LoginController', 'showLogin']);
Flight::route('POST /login', ['LoginController', 'verifyLogin']);
Flight::route('GET /logout', ['LoginController', 'logout']);

// Inscription
Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);        // <- corrigé
Flight::route('POST /api/validate/register', ['AuthController', 'validateRegisterAjax']);
>>>>>>> gaelle
