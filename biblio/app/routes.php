<?php

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/LoginController.php';
require_once __DIR__ . '/controllers/AdminMembreController.php';
require_once __DIR__ . '/controllers/EspaceController.php';
require_once __DIR__ . '/controllers/GestionnaireController.php';

require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/services/AuthGuard.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/PasswordResetRepository.php';
require_once __DIR__ . '/repositories/EmailVerificationRepository.php';
require_once __DIR__ . '/services/EmailVerificationService.php';

use App\Services\AuthGuard;

// Auth (partie binôme)
Flight::route('GET /login', ['LoginController', 'showLogin']);
Flight::route('POST /login', ['LoginController', 'verifyLogin']);
Flight::route('GET /logout', ['LoginController', 'logout']);

Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);
Flight::route('POST /api/validate/register', ['AuthController', 'validateRegisterAjax']);

Flight::route('GET /forgot-password', ['AuthController', 'showForgotPassword']);
Flight::route('POST /forgot-password', ['AuthController', 'postForgotPassword']);
Flight::route('GET /reset-password', ['AuthController', 'showResetPassword']);
Flight::route('POST /reset-password', ['AuthController', 'postResetPassword']);

Flight::route('GET /verify-email/resend', ['AuthController', 'showResendVerification']);
Flight::route('POST /verify-email/resend', ['AuthController', 'postResendVerification']);
Flight::route('POST /verify-email/resend-change', ['AuthController', 'postResendChangeVerification']);
Flight::route('GET /verify-email', ['AuthController', 'verifyEmail']);

// Espace utilisateur connecté (tous rôles)
Flight::route('GET /espace', ['EspaceController', 'index']);
Flight::route('GET /profil', ['EspaceController', 'profil']);
Flight::route('POST /profil', ['EspaceController', 'updateProfil']);

// Espace gestionnaire
Flight::route('GET /gestionnaire/rapport', ['GestionnaireController', 'rapport']);


// Admin - gestion des membres / rôles
Flight::route('GET /admin/membres', ['AdminMembreController', 'index']);
Flight::route('GET /admin/membres/create', ['AdminMembreController', 'create']);
Flight::route('POST /admin/membres/create', ['AdminMembreController', 'store']);
Flight::route('GET /admin/membres/@id:[0-9]+', ['AdminMembreController', 'show']);
Flight::route('GET /admin/membres/@id:[0-9]+/edit', ['AdminMembreController', 'edit']);
Flight::route('POST /admin/membres/@id:[0-9]+/edit', ['AdminMembreController', 'update']);
Flight::route('POST /admin/membres/@id:[0-9]+/delete', ['AdminMembreController', 'delete']);
Flight::route('POST /admin/membres/@id:[0-9]+/purge', ['AdminMembreController', 'hardDelete']);

// Gestion propre des routes inexistantes (404)
Flight::map('notFound', function () {
    $user = AuthGuard::currentUser();
    Flight::response()->status(404);
    Flight::render('404', [
        'baseUrl' => BASE_URL,
        'user' => $user,
    ]);
});

// Tes routes séparées (vitrine, bibliothécaire, gérant, admin + 404)
require_once __DIR__ . '/routes_biblio.php';

