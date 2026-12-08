<?php

namespace App\Services;

use Flight;

class AuthGuard
{
    // Mettre à true uniquement pour les tests sans authentification
    public const BYPASS_AUTH = false;

    private const ROLE_LEVEL = [
        'membre' => 1,
        'bibliothequaire' => 2,
        'gerant' => 3,
        'admin' => 4,
    ];

    public static function currentUser(): ?array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!empty($_SESSION['user'])) {
            return $_SESSION['user'];
        }

        if (self::BYPASS_AUTH) {
            return [
                'id' => 2,
                'nom' => 'Rabe',
                'prenoms' => 'Mialy (Test)',
                'email' => 'mialy@example.com',
                'role' => 'admin',
            ];
        }

        return null;
    }

    public static function check(): bool
    {
        return self::currentUser() !== null;
    }

    public static function hasRole(array|string $roles): bool
    {
        $user = self::currentUser();
        if (!$user) {
            return false;
        }

        $current = $user['role'] ?? 'membre';
        $roles = is_array($roles) ? $roles : [$roles];
        return in_array($current, $roles, true);
    }

    public static function can(string $permission): bool
    {
        if (self::BYPASS_AUTH) {
            return true;
        }

        $user = self::currentUser();
        if (!$user) {
            return false;
        }

        $role = $user['role'] ?? 'membre';
        $permissions = [
            'membre' => ['livre.read'],
            'bibliothequaire' => ['livre.read', 'livre.manage', 'emprunt.manage'],
            'gerant' => ['livre.read', 'livre.manage', 'emprunt.manage', 'rapport.read'],
            'admin' => ['*'],
        ];

        $allowed = $permissions[$role] ?? [];
        return in_array('*', $allowed, true) || in_array($permission, $allowed, true);
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            Flight::redirect(BASE_URL . '/login');
            exit;
        }
    }

    public static function requirePermission(string $permission): void
    {
        if (!self::check()) {
            Flight::redirect(BASE_URL . '/login');
            exit;
        }

        if (!self::can($permission)) {
            Flight::halt(403, 'Accès refusé.');
        }
    }

    public static function requireMinRole(string $minRole): void
    {
        if (self::BYPASS_AUTH) {
            return;
        }

        $user = self::currentUser();
        if (!$user) {
            Flight::redirect(BASE_URL . '/login');
            exit;
        }

        $userLevel = self::ROLE_LEVEL[$user['role'] ?? ''] ?? 0;
        $neededLevel = self::ROLE_LEVEL[$minRole] ?? 99;

        if ($userLevel < $neededLevel) {
            Flight::halt(403, 'Accès refusé : privilèges insuffisants.');
        }
    }
}
