<?php

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/LoginController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/services/AuthGuard.php';
require_once __DIR__ . '/repositories/UserRepository.php';

// Auth (partie binôme)
Flight::route('GET /login', ['LoginController', 'showLogin']);
Flight::route('POST /login', ['LoginController', 'verifyLogin']);
Flight::route('GET /logout', ['LoginController', 'logout']);

Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);
Flight::route('POST /api/validate/register', ['AuthController', 'validateRegisterAjax']);

Flight::route('GET /forgot-password', ['AuthController', 'showForgotPassword']);
Flight::route('POST /forgot-password', ['AuthController', 'postForgotPassword']);

// Tes routes séparées (vitrine, bibliothécaire, gérant, admin + 404)
require_once __DIR__ . '/routes_biblio.php';