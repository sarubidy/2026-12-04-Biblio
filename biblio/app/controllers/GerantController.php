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
            $this->repo->createLivre($titre, (float) ($d['prix'] ?? 0), (int) $d['id_auteur'], (int) $d['id_categorie'], (int) ($d['stock'] ?? 1));
            Flight::redirect(BASE_URL . '/gerant/produits?msg=' . urlencode('Livre ajouté.'));
        } catch (\Throwable $e) {
            Flight::redirect(BASE_URL . '/gerant/produits?err=' . urlencode($e->getMessage()));
        }
    }

    public function updateLivre(string $id): void
    {
        AuthGuard::requireMinRole('gestionnaire');
        $d = Flight::request()->data;

        try {
            $this->repo->updateLivre((int) $id, trim((string) $d['titre']), (float) ($d['prix'] ?? 0), (int) $d['id_auteur'], (int) $d['id_categorie'], (int) ($d['stock'] ?? 0));
            Flight::redirect(BASE_URL . '/gerant/produits?msg=' . urlencode('Livre modifié.'));
        } catch (\Throwable $e) {
            Flight::redirect(BASE_URL . '/gerant/produits?err=' . urlencode($e->getMessage()));
        }
    }

    public function deleteLivre(string $id): void
    {
        AuthGuard::requireMinRole('gestionnaire');
        $this->repo->deleteLivre((int) $id);
        Flight::redirect(BASE_URL . '/gerant/produits?msg=' . urlencode('Livre supprimé.'));
    }

    public function membres(): void
    {
        AuthGuard::requireMinRole('gestionnaire');

        Flight::render('gerant/membres', [
            'user' => AuthGuard::currentUser(),
            'membres' => $this->repo->getAllMembres(),
        ]);
    }

    public function categories(): void
    {
        AuthGuard::requireMinRole('gestionnaire');

        Flight::render('gerant/categories', [
            'user' => AuthGuard::currentUser(),
            'categories' => $this->repo->getCategories(),
            'flash' => Flight::request()->query['msg'] ?? '',
            'error' => Flight::request()->query['err'] ?? '',
        ]);
    }

    public function storeCategory(): void
    {
        AuthGuard::requireMinRole('gestionnaire');
        $libelle = trim((string) (Flight::request()->data['libelle'] ?? ''));

        try {
            if ($libelle === '') {
                throw new \RuntimeException('Le libellé de la catégorie est obligatoire.');
            }
            $this->repo->createCategory($libelle);
            Flight::redirect(BASE_URL . '/gerant/categories?msg=' . urlencode('Catégorie ajoutée.'));
        } catch (\Throwable $e) {
            Flight::redirect(BASE_URL . '/gerant/categories?err=' . urlencode($e->getMessage()));
        }
    }

    public function updateCategory(string $id): void
    {
        AuthGuard::requireMinRole('gestionnaire');
        $libelle = trim((string) (Flight::request()->data['libelle'] ?? ''));

        try {
            if ($libelle === '') {
                throw new \RuntimeException('Le libellé de la catégorie est obligatoire.');
            }
            $this->repo->updateCategory((int) $id, $libelle);
            Flight::redirect(BASE_URL . '/gerant/categories?msg=' . urlencode('Catégorie modifiée.'));
        } catch (\Throwable $e) {
            Flight::redirect(BASE_URL . '/gerant/categories?err=' . urlencode($e->getMessage()));
        }
    }

    public function deleteCategory(string $id): void
    {
        AuthGuard::requireMinRole('gestionnaire');
        $id = (int) $id;

        try {
            $nb = $this->repo->countLivresInCategory($id);
            if ($nb > 0) {
                throw new \RuntimeException("Impossible de supprimer : cette catégorie contient encore {$nb} livre(s).");
            }
            $this->repo->deleteCategory($id);
            Flight::redirect(BASE_URL . '/gerant/categories?msg=' . urlencode('Catégorie supprimée.'));
        } catch (\Throwable $e) {
            Flight::redirect(BASE_URL . '/gerant/categories?err=' . urlencode($e->getMessage()));
        }
    }
}