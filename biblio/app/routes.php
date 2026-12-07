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
Flight::route('GET /', function () {
    Flight::render('auth/login');
});

Flight::route('GET /home', function () {
    Flight::render('home');
});

// Login
Flight::route('GET /login', function () {
    Flight::render('auth/login');
});
Flight::route('POST /login', ['LoginController', 'verifyLogin']);

// Inscription
Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);        // <- corrigé
Flight::route('POST /api/validate/register', ['AuthController', 'validateRegisterAjax']);