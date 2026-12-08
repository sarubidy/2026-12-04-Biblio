<?php

namespace App\Controllers;

use App\Repositories\AdminGerantRepository;
use App\Repositories\CatalogueRepository;
use App\Services\AuthGuard;
use Flight;

class GerantController
{
    private AdminGerantRepository $repo;
    private CatalogueRepository $catRepo;

    public function __construct()
    {
        $db = Flight::db();
        $this->repo = new AdminGerantRepository($db);
        $this->catRepo = new CatalogueRepository($db);
    }

    public function livres(): void
    {
        AuthGuard::requireMinRole('gestionnaire');

        Flight::render('gerant/livres', [
            'user' => AuthGuard::currentUser(),
            'livres' => $this->catRepo->paginateLivres('', null, null, 'titre', 'ASC', 1, 200)['items'],
            'auteurs' => $this->catRepo->getAuteursWithCount(),
            'categories' => $this->catRepo->getCategoriesWithCount(),
            'flash' => Flight::request()->query['msg'] ?? '',
            'error' => Flight::request()->query['err'] ?? '',
        ]);
    }

    public function storeLivre(): void
    {
        AuthGuard::requireMinRole('gestionnaire');
        $d = Flight::request()->data;

        try {
            $titre = trim((string) ($d['titre'] ?? ''));
            if ($titre === '') {
                throw new \RuntimeException('Le titre est obligatoire.');
            }
            $this->repo->createLivre($titre, (int) $d['id_auteur'], (int) $d['id_categorie'], (int) ($d['stock'] ?? 1));
            Flight::redirect(BASE_URL . '/gerant/livres?msg=' . urlencode('Livre ajouté.'));
        } catch (\Throwable $e) {
            Flight::redirect(BASE_URL . '/gerant/livres?err=' . urlencode($e->getMessage()));
        }
    }

    public function updateLivre(string $id): void
    {
        AuthGuard::requireMinRole('gestionnaire');
        $d = Flight::request()->data;

        try {
            $this->repo->updateLivre((int) $id, trim((string) $d['titre']), (int) $d['id_auteur'], (int) $d['id_categorie'], (int) ($d['stock'] ?? 0));
            Flight::redirect(BASE_URL . '/gerant/livres?msg=' . urlencode('Livre modifié.'));
        } catch (\Throwable $e) {
            Flight::redirect(BASE_URL . '/gerant/livres?err=' . urlencode($e->getMessage()));
        }
    }

    public function deleteLivre(string $id): void
    {
        AuthGuard::requireMinRole('gestionnaire');
        $this->repo->deleteLivre((int) $id);
        Flight::redirect(BASE_URL . '/gerant/livres?msg=' . urlencode('Livre supprimé.'));
    }

    public function membres(): void
    {
        AuthGuard::requireMinRole('gestionnaire');

        Flight::render('gerant/membres', [
            'user' => AuthGuard::currentUser(),
            'membres' => $this->repo->getAllMembres(),
        ]);
    }
}