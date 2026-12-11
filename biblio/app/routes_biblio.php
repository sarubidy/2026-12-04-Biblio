<?php

require_once __DIR__ . '/repositories/CatalogueRepository.php';
require_once __DIR__ . '/repositories/EmpruntRepository.php';
require_once __DIR__ . '/repositories/AdminGerantRepository.php';

require_once __DIR__ . '/controllers/VitrineController.php';
require_once __DIR__ . '/controllers/EmpruntController.php';
require_once __DIR__ . '/controllers/GerantController.php';
require_once __DIR__ . '/controllers/AdminController.php';

use App\Controllers\VitrineController;
use App\Controllers\EmpruntController;
use App\Controllers\GerantController;
use App\Controllers\AdminController;
use App\Services\AuthGuard;

// 1. Vitrine / Membre
Flight::route('GET /', [VitrineController::class, 'home']);
Flight::route('GET /livres', [VitrineController::class, 'livres']);
Flight::route('GET /livres/@id', [VitrineController::class, 'livreDetail']);
Flight::route('GET /produits', [VitrineController::class, 'livres']);
Flight::route('GET /produits/@id', [VitrineController::class, 'livreDetail']);
Flight::route('GET /categories', [VitrineController::class, 'categories']);
Flight::route('GET /auteurs', [VitrineController::class, 'auteurs']);
Flight::route('GET /marques', [VitrineController::class, 'auteurs']);

// 2. Bibliothécaire / Commandes-mouvements
Flight::route('GET /emprunts', [EmpruntController::class, 'index']);
Flight::route('GET /emprunts/create', [EmpruntController::class, 'createForm']);
Flight::route('GET /emprunts/@id:[0-9]+', [EmpruntController::class, 'show']);
Flight::route('POST /emprunts', [EmpruntController::class, 'store']);
Flight::route('POST /emprunts/@id:[0-9]+/status', [EmpruntController::class, 'updateStatus']);
Flight::route('POST /emprunts/@id:[0-9]+/lines', [EmpruntController::class, 'addLine']);
Flight::route('POST /emprunts/lines/@lineId:[0-9]+/delete', [EmpruntController::class, 'removeLine']);
Flight::route('POST /emprunts/retour/@id', [EmpruntController::class, 'retour']);
// Alias papeterie (compatibilité)
Flight::route('GET /commandes', [EmpruntController::class, 'index']);
Flight::route('GET /commandes/create', [EmpruntController::class, 'createForm']);
Flight::route('GET /commandes/@id:[0-9]+', [EmpruntController::class, 'show']);
Flight::route('POST /commandes', [EmpruntController::class, 'store']);
Flight::route('POST /commandes/@id:[0-9]+/status', [EmpruntController::class, 'updateStatus']);
Flight::route('POST /commandes/@id:[0-9]+/lines', [EmpruntController::class, 'addLine']);
Flight::route('POST /commandes/lines/@lineId:[0-9]+/delete', [EmpruntController::class, 'removeLine']);
Flight::route('POST /commandes/retour/@id', [EmpruntController::class, 'retour']);

// 3. Gérant (et Admin supérieur)
Flight::route('GET /gerant/livres', [GerantController::class, 'livres']);
Flight::route('POST /gerant/livres', [GerantController::class, 'storeLivre']);
Flight::route('POST /gerant/livres/@id/update', [GerantController::class, 'updateLivre']);
Flight::route('POST /gerant/livres/@id/delete', [GerantController::class, 'deleteLivre']);
Flight::route('POST /gerant/livres/@id/purge', [GerantController::class, 'hardDeleteLivre']);
// Alias papeterie (compatibilité)
Flight::route('GET /gerant/produits', [GerantController::class, 'livres']);
Flight::route('POST /gerant/produits', [GerantController::class, 'storeLivre']);
Flight::route('POST /gerant/produits/@id/update', [GerantController::class, 'updateLivre']);
Flight::route('POST /gerant/produits/@id/delete', [GerantController::class, 'deleteLivre']);
Flight::route('POST /gerant/produits/@id/purge', [GerantController::class, 'hardDeleteLivre']);

Flight::route('GET /gerant/categories', [GerantController::class, 'categories']);
Flight::route('POST /gerant/categories', [GerantController::class, 'storeCategory']);
Flight::route('POST /gerant/categories/@id/update', [GerantController::class, 'updateCategory']);
Flight::route('POST /gerant/categories/@id/delete', [GerantController::class, 'deleteCategory']);
Flight::route('POST /gerant/categories/@id/purge', [GerantController::class, 'hardDeleteCategory']);
Flight::route('GET /gerant/membres', [GerantController::class, 'membres']);

// 4. Admin (rôle supérieur : dashboard, rôles, gérants & bibliothécaires)
Flight::route('GET /admin/dashboard', [AdminController::class, 'dashboard']);
Flight::route('GET /admin/roles', [AdminController::class, 'roles']);
Flight::route('POST /admin/roles', [AdminController::class, 'storeRole']);
Flight::route('POST /admin/roles/@id/update', [AdminController::class, 'updateRole']);
Flight::route('POST /admin/roles/@id/delete', [AdminController::class, 'deleteRole']);
Flight::route('GET /admin/staff', [AdminController::class, 'staff']);
Flight::route('POST /admin/staff', [AdminController::class, 'storeStaff']);
Flight::route('POST /admin/staff/@id/role', [AdminController::class, 'changeRole']);

// Page 404
Flight::map('notFound', function () {
    Flight::response()->status(404);
    Flight::render('404', ['user' => AuthGuard::currentUser()]);
});