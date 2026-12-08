<?php

namespace App\Controllers;

use App\Repositories\CatalogueRepository;
use App\Services\AuthGuard;
use Flight;

class VitrineController
{
    private CatalogueRepository $repo;

    public function __construct()
    {
        $this->repo = new CatalogueRepository(Flight::db());
    }

    private function guardCatalogueRead(): void
    {
        // Lecture catalogue produits : utilisateur connecté (utilisateur/gestionnaire/admin)
        if (!AuthGuard::check()) {
            Flight::redirect(BASE_URL . '/login');
            exit;
        }

        // Administrateur redirigé vers son espace
        if (AuthGuard::hasRole('administrateur')) {
            Flight::redirect(BASE_URL . '/admin/membres');
            exit;
        }
    }

    public function home(): void
    {
        // Accueil public
        if (AuthGuard::hasRole('administrateur')) {
            Flight::redirect(BASE_URL . '/admin/membres');
            exit;
        }
        Flight::render('vitrine/home', [
            'user' => AuthGuard::currentUser(),
            'stats' => $this->repo->getHomeStats(),
            'recents' => $this->repo->getRecentLivres(4),
            'categories' => $this->repo->getCategoriesWithCount(),
        ]);
    }

    public function livres(): void
    {
        $this->guardCatalogueRead();
        $q = Flight::request()->query;
        $search = trim((string) ($q['q'] ?? ''));
        $catId = ($q['categorie'] ?? '') !== '' ? (int) $q['categorie'] : null;
        $autId = ($q['auteur'] ?? '') !== '' ? (int) $q['auteur'] : null;
        $sort = (string) ($q['sort'] ?? 'titre');
        $dir = (string) ($q['dir'] ?? 'ASC');
        $page = max(1, (int) ($q['page'] ?? 1));

        Flight::render('vitrine/livres', [
            'user' => AuthGuard::currentUser(),
            'pagination' => $this->repo->paginateLivres($search, $catId, $autId, $sort, $dir, $page, 6),
            'categories' => $this->repo->getCategoriesWithCount(),
            'auteurs' => $this->repo->getAuteursWithCount(),
            'filters' => [
                'q' => $search,
                'categorie' => $catId,
                'auteur' => $autId,
                'sort' => $sort,
                'dir' => $dir,
            ],
        ]);
    }

    public function livreDetail(string $id): void
    {
        $this->guardCatalogueRead();
        if (!ctype_digit($id) || (int) $id <= 0) {
            Flight::notFound();
            return;
        }

        $livre = $this->repo->findLivreDetail((int) $id);
        if (!$livre) {
            Flight::notFound();
            return;
        }

        Flight::render('vitrine/livre_detail', [
            'user' => AuthGuard::currentUser(),
            'livre' => $livre,
        ]);
    }

    public function categories(): void
    {
        $this->guardCatalogueRead();
        Flight::render('vitrine/categories', [
            'user' => AuthGuard::currentUser(),
            'categories' => $this->repo->getCategoriesWithCount(),
        ]);
    }

    public function auteurs(): void
    {
        $this->guardCatalogueRead();
        Flight::render('vitrine/auteurs', [
            'user' => AuthGuard::currentUser(),
            'auteurs' => $this->repo->getAuteursWithCount(),
        ]);
    }
}