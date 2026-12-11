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

    /** Paramètres de liste (recherche, filtres, tri, page) lus et validés depuis un tableau (GET ou « retour »). */
    private function listParams(array $q): array
    {
        $sort = (string) ($q['sort'] ?? 'id');
        $dir = strtoupper((string) ($q['dir'] ?? 'DESC'));
        $statut = (string) ($q['statut'] ?? '');

        return [
            'q' => trim((string) ($q['q'] ?? '')),
            'categorie' => ($q['categorie'] ?? '') !== '' ? (int) $q['categorie'] : null,
            'auteur' => ($q['auteur'] ?? '') !== '' ? (int) $q['auteur'] : null,
            'stock_max' => isset($q['stock_max']) && filter_var($q['stock_max'], FILTER_VALIDATE_INT) !== false
                ? max(0, min(100000, (int) $q['stock_max'])) : null,
            'statut' => in_array($statut, ['en_stock', 'rupture'], true) ? $statut : '',
            'sort' => in_array($sort, ['id', 'titre', 'auteur', 'categorie', 'dispo', 'prix_achat', 'prix_vente'], true) ? $sort : 'id',
            'dir' => $dir === 'ASC' ? 'ASC' : 'DESC',
        ];
    }

    /** URL de retour vers la liste en conservant recherche / filtres / tri / page après une action. */
    private function listUrl(string $type, string $message): string
    {
        $raw = (string) (Flight::request()->data['retour'] ?? '');
        parse_str($raw, $back);
        $params = array_filter($this->listParams($back), fn($v) => $v !== '' && $v !== null);
        if ((int) ($back['page'] ?? 1) > 1) {
            $params['page'] = (int) $back['page'];
        }
        $params[$type] = $message;
        return BASE_URL . '/gerant/produits?' . http_build_query($params);
    }

    public function livres(): void
    {
        AuthGuard::requireMinRole('gestionnaire');

        $q = Flight::request()->query;
        $filters = $this->listParams($q->getData());
        $page = max(1, (int) ($q['page'] ?? 1));

        Flight::render('gerant/livres', [
            'user' => AuthGuard::currentUser(),
            'pagination' => $this->catRepo->paginateLivres(
                $filters['q'], $filters['categorie'], $filters['auteur'],
                $filters['sort'], $filters['dir'], $page, 15, $filters['statut'], $filters['stock_max']
            ),
            'filters' => $filters,
            'auteurs' => $this->catRepo->getAuteursWithCount(),
            'categories' => $this->catRepo->getCategoriesWithCount(),
            'flash' => $q['msg'] ?? '',
            'error' => $q['err'] ?? '',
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
            $prixAchat = filter_var($d['prix_achat'] ?? null, FILTER_VALIDATE_FLOAT);
            $prixVente = filter_var($d['prix_vente'] ?? null, FILTER_VALIDATE_FLOAT);
            if ($prixAchat === false || $prixVente === false || $prixAchat < 0 || $prixVente < 0) {
                throw new \RuntimeException('Les prix doivent être des nombres positifs ou nuls.');
            }
            $this->repo->createLivre($titre, (int) $d['id_auteur'], (int) $d['id_categorie'], (int) ($d['stock'] ?? 1), $prixAchat, $prixVente);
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
            $prixAchat = filter_var($d['prix_achat'] ?? null, FILTER_VALIDATE_FLOAT);
            $prixVente = filter_var($d['prix_vente'] ?? null, FILTER_VALIDATE_FLOAT);
            if ($prixAchat === false || $prixVente === false || $prixAchat < 0 || $prixVente < 0) {
                throw new \RuntimeException('Les prix doivent être des nombres positifs ou nuls.');
            }
            $this->repo->updateLivre((int) $id, trim((string) $d['titre']), (int) $d['id_auteur'], (int) $d['id_categorie'], (int) ($d['stock'] ?? 0), $prixAchat, $prixVente);
            Flight::redirect($this->listUrl('msg', 'Livre modifié.'));
        } catch (\Throwable $e) {
            Flight::redirect($this->listUrl('err', $e->getMessage()));
        }
    }

    public function deleteLivre(string $id): void
    {
        AuthGuard::requireMinRole('gestionnaire');
        $this->repo->deleteLivre((int) $id);
        Flight::redirect($this->listUrl('msg', 'Produit placé dans la corbeille.'));
    }

    public function corbeille(): void
    {
        AuthGuard::requireMinRole('gestionnaire');
        Flight::render('gerant/corbeille', [
            'user' => AuthGuard::currentUser(),
            'produits' => $this->repo->getDeletedProduits(),
            'journal' => $this->repo->getCorbeilleJournal(),
            'flash' => Flight::request()->query['msg'] ?? '',
            'error' => Flight::request()->query['err'] ?? '',
        ]);
    }

    public function restaurerLivre(string $id): void
    {
        AuthGuard::requireMinRole('gestionnaire');
        $user = AuthGuard::currentUser() ?? [];
        $actorName = trim(($user['nom'] ?? '') . ' ' . ($user['prenoms'] ?? '')) ?: ($user['email'] ?? 'Administrateur');
        $restaure = $this->repo->restoreLivre((int) $id, isset($user['id']) ? (int) $user['id'] : null, $actorName);
        $param = $restaure ? 'msg' : 'err';
        $message = $restaure ? 'Produit restauré.' : 'Ce produit n’est pas dans la corbeille.';
        Flight::redirect(BASE_URL . '/gerant/corbeille?' . $param . '=' . urlencode($message));
    }

    public function supprimerDefinitivementLivre(string $id): void
    {
        AuthGuard::requireMinRole('administrateur');
        $user = AuthGuard::currentUser() ?? [];
        $actorName = trim(($user['nom'] ?? '') . ' ' . ($user['prenoms'] ?? '')) ?: ($user['email'] ?? 'Administrateur');
        $supprime = $this->repo->permanentlyDeleteLivre((int) $id, isset($user['id']) ? (int) $user['id'] : null, $actorName);
        $param = $supprime ? 'msg' : 'err';
        $message = $supprime
            ? 'Produit supprimé définitivement.'
            : 'Ce produit n’est pas dans la corbeille.';
        Flight::redirect(BASE_URL . '/gerant/corbeille?' . $param . '=' . urlencode($message));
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
