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
        AuthGuard::requireMinRole('utilisateur');

        $q = Flight::request()->query;
        $isDate = fn($v) => is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) && strtotime($v) !== false;

        $statut = (string) ($q['statut'] ?? '');
        $du = $isDate($q['du'] ?? null) ? $q['du'] : '';
        $au = $isDate($q['au'] ?? null) ? $q['au'] : '';
        if ($du !== '' && $au !== '' && $du > $au) {
            [$du, $au] = [$au, $du]; // période inversée : on remet dans l'ordre
        }
        $sort = (string) ($q['sort'] ?? 'date');
        $dir = strtoupper((string) ($q['dir'] ?? 'DESC'));
        $filters = [
            'sort' => in_array($sort, ['date', 'numero', 'client', 'nb_produits', 'statut'], true) ? $sort : 'date',
            'dir' => $dir === 'ASC' ? 'ASC' : 'DESC',
            'statut' => in_array($statut, ['en_cours', 'cloturee', 'en_retard'], true) ? $statut : '',
            'du' => $du,
            'au' => $au,
            'categorie' => ($q['categorie'] ?? '') !== '' ? (int) $q['categorie'] : null,
        ];

        Flight::render('bibliothecaire/emprunts', [
            'user' => AuthGuard::currentUser(),
            'emprunts' => $this->empruntRepo->getAllWithLignes($filters),
            'filters' => $filters,
            'categories' => $this->catRepo->getCategoriesWithCount(),
            'flash' => Flight::request()->query['msg'] ?? '',
            'error' => Flight::request()->query['err'] ?? '',
        ]);
    }

    public function show(string $id): void
    {
        AuthGuard::requireMinRole('utilisateur');
        $commande = $this->empruntRepo->findByIdWithLignes((int)$id);
        if (!$commande) {
            Flight::notFound();
            return;
        }

        Flight::render('bibliothecaire/commande_show', [
            'user' => AuthGuard::currentUser(),
            'commande' => $commande,
            'flash' => Flight::request()->query['msg'] ?? '',
            'error' => Flight::request()->query['err'] ?? '',
        ]);
    }

    public function createForm(): void
    {
        AuthGuard::requireMinRole('utilisateur');

        Flight::render('bibliothecaire/emprunt_create', [
            'user' => AuthGuard::currentUser(),
            'membres' => $this->adminRepo->getAllMembres(),
            'livres' => $this->catRepo->paginateLivres('', null, null, 'titre', 'ASC', 1, 200)['items'],
            'error' => Flight::request()->query['err'] ?? '',
        ]);
    }

    public function store(): void
    {
        AuthGuard::requireMinRole('utilisateur');

        $req = Flight::request()->data;
        $membreId = (int) ($req['id_membre'] ?? 0);
        $livreIds = $req['produits'] ?? $req['livres'] ?? [];
        $livreIds = is_array($livreIds) ? $livreIds : [];

        try {
            if ($membreId <= 0) {
                throw new \RuntimeException('Veuillez choisir un client/membre.');
            }
            $this->empruntRepo->creerEmprunt($membreId, $livreIds);
            Flight::redirect(BASE_URL . '/commandes?msg=' . urlencode('Commande / sortie enregistrée avec succès.'));
        } catch (\Throwable $e) {
            Flight::redirect(BASE_URL . '/commandes/create?err=' . urlencode($e->getMessage()));
        }
    }

    public function retour(string $id): void
    {
        AuthGuard::requireMinRole('utilisateur');

        $redirect = BASE_URL . '/commandes';
        $ref = $_SERVER['HTTP_REFERER'] ?? '';
        if (is_string($ref) && $ref !== '') {
            $refPath = parse_url($ref, PHP_URL_PATH) ?: '';
            if (preg_match('#/(commandes|emprunts)/\d+$#', $refPath)) {
                $redirect = $refPath;
            }
        }

        try {
            $this->empruntRepo->validerRetour((int) $id);
            $sep = str_contains($redirect, '?') ? '&' : '?';
            Flight::redirect($redirect . $sep . 'msg=' . urlencode('Retour / clôture enregistré(e).'));
        } catch (\Throwable $e) {
            $sep = str_contains($redirect, '?') ? '&' : '?';
            Flight::redirect($redirect . $sep . 'err=' . urlencode($e->getMessage()));
        }
    }
}
