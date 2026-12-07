<?php

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/LoginController.php';
require_once __DIR__ . '/controllers/ObjetController.php';
require_once __DIR__ . '/controllers/LivreController.php';
require_once __DIR__ . '/controllers/AdminMembreController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/services/ObjetService.php';
require_once __DIR__ . '/services/AuthGuard.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/ObjetRepository.php';
require_once __DIR__ . '/repositories/LivreRepository.php';

use App\Controllers\LivreController;
use App\Services\AuthGuard;

// Livres (dev)
Flight::route('GET /', [LivreController::class, 'index']);
Flight::route('GET /livres', [LivreController::class, 'index']);
Flight::route('GET /livres/@id', [LivreController::class, 'show']);

// Auth
Flight::route('GET /login', ['LoginController', 'showLogin']);
Flight::route('POST /login', ['LoginController', 'verifyLogin']);
Flight::route('GET /logout', ['LoginController', 'logout']);

Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);
Flight::route('POST /api/validate/register', ['AuthController', 'validateRegisterAjax']);

Flight::route('GET /forgot-password', ['AuthController', 'showForgotPassword']);
Flight::route('POST /forgot-password', ['AuthController', 'postForgotPassword']);

// Admin - gestion des membres / rôles
Flight::route('GET /admin/membres', ['AdminMembreController', 'index']);
Flight::route('GET /admin/membres/create', ['AdminMembreController', 'create']);
Flight::route('POST /admin/membres/create', ['AdminMembreController', 'store']);
Flight::route('GET /admin/membres/@id:[0-9]+/edit', ['AdminMembreController', 'edit']);
Flight::route('POST /admin/membres/@id:[0-9]+/edit', ['AdminMembreController', 'update']);
Flight::route('POST /admin/membres/@id:[0-9]+/delete', ['AdminMembreController', 'delete']);

// Gestion propre des routes inexistantes (404)
Flight::map('notFound', function () {
    $user = AuthGuard::currentUser();
    Flight::response()->status(404);
    Flight::render('404', [
        'baseUrl' => BASE_URL,
        'user' => $user,
    ]);
});
