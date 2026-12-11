<?php

namespace App\Controllers;

use App\Repositories\AdminGerantRepository;
use App\Services\AuthGuard;
use Flight;

class AdminController
{
    private AdminGerantRepository $repo;

    public function __construct()
    {
        $this->repo = new AdminGerantRepository(Flight::db());
    }

    public function dashboard(): void
    {
        AuthGuard::requireMinRole('administrateur');

        $seuilStockBas = $this->repo->getLowStockThreshold();
        Flight::render('admin/dashboard', [
            'user' => AuthGuard::currentUser(),
            'metrics' => $this->repo->getDashboardMetrics(),
            'seuilStockBas' => $seuilStockBas,
            'produitsStockBas' => $this->repo->getLowStockProducts($seuilStockBas),
            'commandesEnRetard' => $this->repo->getOverdueCommandLines(),
            'flash' => Flight::request()->query['msg'] ?? '',
            'error' => Flight::request()->query['err'] ?? '',
        ]);
    }

    public function updateLowStockThreshold(): void
    {
        AuthGuard::requireMinRole('administrateur');
        $value = filter_var(Flight::request()->data['seuil_stock_bas'] ?? null, FILTER_VALIDATE_INT);
        if ($value === false || $value < 1 || $value > 100000) {
            Flight::redirect(BASE_URL . '/admin/dashboard?err=' . urlencode('Le seuil doit être un entier entre 1 et 100 000.'));
            return;
        }

        $this->repo->updateLowStockThreshold($value);
        Flight::redirect(BASE_URL . '/admin/dashboard?msg=' . urlencode('Seuil de stock bas mis à jour.'));
    }

    public function roles(): void
    {
        AuthGuard::requireMinRole('administrateur');

        Flight::render('admin/roles', [
            'user' => AuthGuard::currentUser(),
            'roles' => $this->repo->getRoles(),
            'flash' => Flight::request()->query['msg'] ?? '',
            'error' => Flight::request()->query['err'] ?? '',
        ]);
    }

    public function storeRole(): void
    {
        AuthGuard::requireMinRole('administrateur');
        $nom = trim((string) (Flight::request()->data['nom'] ?? ''));

        try {
            if ($nom === '') {
                throw new \RuntimeException('Le nom du rôle est obligatoire.');
            }
            $this->repo->createRole($nom);
            Flight::redirect(BASE_URL . '/admin/roles?msg=' . urlencode('Rôle créé.'));
        } catch (\Throwable $e) {
            Flight::redirect(BASE_URL . '/admin/roles?err=' . urlencode($e->getMessage()));
        }
    }

    public function updateRole(string $id): void
    {
        AuthGuard::requireMinRole('administrateur');
        $nom = trim((string) (Flight::request()->data['nom'] ?? ''));

        try {
            if ($nom === '') {
                throw new \RuntimeException('Le nom du rôle est obligatoire.');
            }
            $this->repo->updateRole((int) $id, $nom);
            Flight::redirect(BASE_URL . '/admin/roles?msg=' . urlencode('Rôle mis à jour.'));
        } catch (\Throwable $e) {
            Flight::redirect(BASE_URL . '/admin/roles?err=' . urlencode($e->getMessage()));
        }
    }

    public function deleteRole(string $id): void
    {
        AuthGuard::requireMinRole('administrateur');

        try {
            $this->repo->deleteRole((int) $id);
            Flight::redirect(BASE_URL . '/admin/roles?msg=' . urlencode('Rôle supprimé.'));
        } catch (\Throwable $e) {
            Flight::redirect(BASE_URL . '/admin/roles?err=' . urlencode('Impossible de supprimer un rôle utilisé.'));
        }
    }

    public function staff(): void
    {
        AuthGuard::requireMinRole('administrateur');

        Flight::render('admin/staff', [
            'user' => AuthGuard::currentUser(),
            'utilisateurs' => $this->repo->getAllMembres(),
            'roles' => $this->repo->getRoles(),
            'flash' => Flight::request()->query['msg'] ?? '',
            'error' => Flight::request()->query['err'] ?? '',
        ]);
    }

    public function storeStaff(): void
    {
        AuthGuard::requireMinRole('administrateur');
        $d = Flight::request()->data;

        try {
            $this->repo->createStaffUser(
                trim((string) $d['nom']),
                trim((string) $d['prenoms']),
                trim((string) $d['email']),
                trim((string) $d['telephone']),
                (string) $d['password'],
                (int) $d['role_id']
            );
            Flight::redirect(BASE_URL . '/admin/staff?msg=' . urlencode('Compte créé avec succès.'));
        } catch (\Throwable $e) {
            Flight::redirect(BASE_URL . '/admin/staff?err=' . urlencode($e->getMessage()));
        }
    }

    public function changeRole(string $id): void
    {
        AuthGuard::requireMinRole('administrateur');
        $roleId = (int) (Flight::request()->data['role_id'] ?? 1);
        $this->repo->updateUserRole((int) $id, $roleId);
        Flight::redirect(BASE_URL . '/admin/staff?msg=' . urlencode('Rôle mis à jour.'));
    }
}
