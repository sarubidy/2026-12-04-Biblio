<?php

namespace App\Controllers;

use App\Repositories\LivreRepository;
use App\Services\AuthGuard;
use Flight;

class LivreController
{
    private LivreRepository $repo;

    public function __construct()
    {
        $this->repo = new LivreRepository(Flight::db());
    }

    public function index(): void
    {
        AuthGuard::requireLogin();
        if (AuthGuard::hasRole('administrateur')) {
            Flight::redirect(BASE_URL . '/admin/membres');
            return;
        }
        AuthGuard::requirePermission('livre.read');

        $query = Flight::request()->query;
        $search = trim((string) ($query['q'] ?? ''));
        $categorieId = isset($query['categorie']) && $query['categorie'] !== ''
            ? (int) $query['categorie']
            : null;
        $sort = (string) ($query['sort'] ?? 'titre');
        $direction = (string) ($query['dir'] ?? 'ASC');
        $page = max(1, (int) ($query['page'] ?? 1));

        $pagination = $this->repo->paginate($search, $categorieId, $sort, $direction, $page, 5);
        $categories = $this->repo->getCategories();

        ob_start();
        Flight::render('livres/index', [
            'baseUrl' => BASE_URL,
            'pagination' => $pagination,
            'categories' => $categories,
            'filters' => [
                'q' => $search,
                'categorie' => $categorieId,
                'sort' => $sort,
                'dir' => $direction,
            ],
        ]);
        $content = ob_get_clean();

        Flight::render('layout', [
            'title' => 'Liste des livres',
            'baseUrl' => BASE_URL,
            'user' => AuthGuard::currentUser(),
            'content' => $content,
        ]);
    }

    public function show(string $id): void
    {
        AuthGuard::requireLogin();
        if (AuthGuard::hasRole('administrateur')) {
            Flight::redirect(BASE_URL . '/admin/membres');
            return;
        }
        AuthGuard::requirePermission('livre.read');

        if (!ctype_digit($id) || (int) $id <= 0) {
            Flight::notFound();
            return;
        }

        $livre = $this->repo->findDetailById((int) $id);
        if (!$livre) {
            Flight::notFound();
            return;
        }

        ob_start();
        Flight::render('livres/show', [
            'baseUrl' => BASE_URL,
            'livre' => $livre,
        ]);
        $content = ob_get_clean();

        Flight::render('layout', [
            'title' => $livre['titre'] . ' — Détail',
            'baseUrl' => BASE_URL,
            'user' => AuthGuard::currentUser(),
            'content' => $content,
        ]);
    }
}