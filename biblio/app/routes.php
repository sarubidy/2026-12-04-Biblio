<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/LoginController.php';
require_once __DIR__ . '/controllers/ObjetController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/services/ObjetService.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/ObjetRepository.php';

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