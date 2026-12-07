<?php

namespace App\Controllers;

use App\Repositories\EmpruntRepository;
use App\Repositories\CatalogueRepository;
use App\Repositories\AdminGerantRepository;
use App\Services\AuthGuard;
use Flight;

class EmpruntController
{
    private EmpruntRepository $empruntRepo;
    private CatalogueRepository $catRepo;
    private AdminGerantRepository $adminRepo;

    public function __construct()
    {
        $db = Flight::db();
        $this->empruntRepo = new EmpruntRepository($db);
        $this->catRepo = new CatalogueRepository($db);
        $this->adminRepo = new AdminGerantRepository($db);
    }

    public function index(): void
    {
        AuthGuard::requireMinRole('bibliothequaire');

        Flight::render('bibliothecaire/emprunts', [
            'user' => AuthGuard::currentUser(),
            'emprunts' => $this->empruntRepo->getAllWithLignes(),
            'flash' => Flight::request()->query['msg'] ?? '',
            'error' => Flight::request()->query['err'] ?? '',
        ]);
    }

    public function createForm(): void
    {
        AuthGuard::requireMinRole('bibliothequaire');

        Flight::render('bibliothecaire/emprunt_create', [
            'user' => AuthGuard::currentUser(),
            'membres' => $this->adminRepo->getAllMembres(),
            'livres' => $this->catRepo->paginateLivres('', null, null, 'titre', 'ASC', 1, 200)['items'],
            'error' => Flight::request()->query['err'] ?? '',
        ]);
    }

    public function store(): void
    {
        AuthGuard::requireMinRole('bibliothequaire');

        $req = Flight::request()->data;
        $membreId = (int) ($req['id_membre'] ?? 0);
        $livreIds = is_array($req['livres'] ?? null) ? $req['livres'] : [];

        try {
            if ($membreId <= 0) {
                throw new \RuntimeException('Veuillez choisir un membre.');
            }
            $this->empruntRepo->creerEmprunt($membreId, $livreIds);
            Flight::redirect(BASE_URL . '/emprunts?msg=' . urlencode('Emprunt validé avec succès.'));
        } catch (\Throwable $e) {
            Flight::redirect(BASE_URL . '/emprunts/create?err=' . urlencode($e->getMessage()));
        }
    }

    public function retour(string $id): void
    {
        AuthGuard::requireMinRole('bibliothequaire');

        try {
            $this->empruntRepo->validerRetour((int) $id);
            Flight::redirect(BASE_URL . '/emprunts?msg=' . urlencode('Retour enregistré.'));
        } catch (\Throwable $e) {
            Flight::redirect(BASE_URL . '/emprunts?err=' . urlencode($e->getMessage()));
        }
    }
}