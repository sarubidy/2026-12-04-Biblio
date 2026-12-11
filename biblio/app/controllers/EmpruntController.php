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

    private function isManager(): bool
    {
        return AuthGuard::hasRole('gestionnaire') || AuthGuard::hasRole('administrateur');
    }

    private function canAccessCommande(array $commande): bool
    {
        $user = AuthGuard::currentUser();
        if (!$user) return false;
        if ($this->isManager()) return true;
        return (int)$commande['id_membre'] === (int)$user['id'];
    }

    private function ensureCanAccessCommandeId(int $id): array
    {
        $commande = $this->empruntRepo->findByIdWithLignes($id);
        if (!$commande) {
            Flight::notFound();
            exit;
        }
        if (!$this->canAccessCommande($commande)) {
            Flight::halt(403, 'Accès refusé : vous ne pouvez accéder qu\'à vos propres commandes.');
            exit;
        }
        return $commande;
    }

    public function index(): void
    {
        AuthGuard::requireMinRole('utilisateur');
        $user = AuthGuard::currentUser();
        $membreId = $this->isManager() ? null : (int)($user['id'] ?? 0);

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
            'user' => $user,
            'emprunts' => $this->empruntRepo->getAllWithLignes($filters, $membreId),
            'isManager' => $this->isManager(),
            'filters' => $filters,
            'categories' => $this->catRepo->getCategoriesWithCount(),
            'flash' => Flight::request()->query['msg'] ?? '',
            'error' => Flight::request()->query['err'] ?? '',
        ]);
    }

    public function show(string $id): void
    {
        AuthGuard::requireMinRole('utilisateur');
        $commande = $this->ensureCanAccessCommandeId((int)$id);

        Flight::render('bibliothecaire/commande_show', [
            'user' => AuthGuard::currentUser(),
            'commande' => $commande,
            'produits' => $this->catRepo->paginateLivres('', null, null, 'titre', 'ASC', 1, 200)['items'],
            'isManager' => $this->isManager(),
            'flash' => Flight::request()->query['msg'] ?? '',
            'error' => Flight::request()->query['err'] ?? '',
        ]);
    }

    public function createForm(): void
    {
        AuthGuard::requireMinRole('utilisateur');
        $user = AuthGuard::currentUser();

        Flight::render('bibliothecaire/emprunt_create', [
            'user' => $user,
            'membres' => $this->isManager() ? $this->adminRepo->getAllMembres() : [],
            'isManager' => $this->isManager(),
            'livres' => $this->catRepo->paginateLivres('', null, null, 'titre', 'ASC', 1, 200)['items'],
            'error' => Flight::request()->query['err'] ?? '',
        ]);
    }

    public function store(): void
    {
        AuthGuard::requireMinRole('utilisateur');
        $user = AuthGuard::currentUser();

        $req = Flight::request()->data;
        $membreId = $this->isManager() ? (int) ($req['id_membre'] ?? 0) : (int)($user['id'] ?? 0);
        $livreIds = $req['produits'] ?? $req['livres'] ?? [];
        $livreIds = is_array($livreIds) ? $livreIds : [];

        try {
            if ($membreId <= 0) {
                throw new \RuntimeException('Client/membre invalide.');
            }
            // utilisateur ne crée que pour lui-même (déjà forcé)
            $id = $this->empruntRepo->creerEmprunt($membreId, $livreIds);
            Flight::redirect(BASE_URL . '/commandes/' . $id . '?msg=' . urlencode('Commande créée (brouillon).'));
        } catch (\Throwable $e) {
            Flight::redirect(BASE_URL . '/commandes/create?err=' . urlencode($e->getMessage()));
        }
    }

    public function addLine(string $id): void
    {
        AuthGuard::requireMinRole('utilisateur');
        $commande = $this->ensureCanAccessCommandeId((int)$id);
        $produitId = (int)(Flight::request()->data['id_produit'] ?? 0);

        try {
            if ($produitId <= 0) throw new \RuntimeException('Produit invalide.');
            $this->empruntRepo->addLine((int)$commande['id'], $produitId);
            Flight::redirect(BASE_URL . '/commandes/' . (int)$commande['id'] . '?msg=' . urlencode('Ligne ajoutée. Total recalculé.'));
        } catch (\Throwable $e) {
            Flight::redirect(BASE_URL . '/commandes/' . (int)$commande['id'] . '?err=' . urlencode($e->getMessage()));
        }
    }

    public function removeLine(string $lineId): void
    {
        AuthGuard::requireMinRole('utilisateur');
        // récupérer la commande via ligne
        $db = Flight::db();
        $stmt = $db->prepare('SELECT id_commande FROM commande_ligne WHERE id = :id');
        $stmt->execute([':id' => (int)$lineId]);
        $commandeId = (int)($stmt->fetchColumn() ?: 0);
        if ($commandeId <= 0) { Flight::notFound(); return; }
        $this->ensureCanAccessCommandeId($commandeId);

        try {
            $cid = $this->empruntRepo->removeLine((int)$lineId);
            Flight::redirect(BASE_URL . '/commandes/' . $cid . '?msg=' . urlencode('Ligne supprimée. Total recalculé.'));
        } catch (\Throwable $e) {
            Flight::redirect(BASE_URL . '/commandes/' . $commandeId . '?err=' . urlencode($e->getMessage()));
        }
    }

    public function updateStatus(string $id): void
    {
        AuthGuard::requireMinRole('utilisateur');
        $commande = $this->ensureCanAccessCommandeId((int)$id);
        $status = trim((string)(Flight::request()->data['statut'] ?? ''));

        try {
            if ($status === 'cancelled' && !$this->isManager()) {
                throw new \RuntimeException('Seul le gestionnaire peut annuler une commande.');
            }
            // utilisateur peut modifier seulement ses propres commandes (déjà vérifié) pour validate/deliver
            $this->empruntRepo->updateStatus((int)$commande['id'], $status);
            Flight::redirect(BASE_URL . '/commandes/' . (int)$commande['id'] . '?msg=' . urlencode('Statut mis à jour.'));
        } catch (\Throwable $e) {
            Flight::redirect(BASE_URL . '/commandes/' . (int)$commande['id'] . '?err=' . urlencode($e->getMessage()));
        }
    }

    public function retour(string $id): void
    {
        AuthGuard::requireMinRole('utilisateur');
        // ownership check via line
        $db = Flight::db();
        $stmt = $db->prepare('SELECT id_commande FROM commande_ligne WHERE id = :id');
        $stmt->execute([':id' => (int)$id]);
        $commandeId = (int)($stmt->fetchColumn() ?: 0);
        if ($commandeId <= 0) { Flight::notFound(); return; }
        $this->ensureCanAccessCommandeId($commandeId);

        $redirect = BASE_URL . '/commandes/' . $commandeId;
        try {
            $this->empruntRepo->validerRetour((int) $id);
            Flight::redirect($redirect . '?msg=' . urlencode('Retour / clôture enregistré(e).'));
        } catch (\Throwable $e) {
            Flight::redirect($redirect . '?err=' . urlencode($e->getMessage()));
        }
    }
}
