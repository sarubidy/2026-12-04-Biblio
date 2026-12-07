<?php

namespace App\Services;

class AuthGuard
{
    // Mettre à true uniquement pour les tests sans authentification
    public const BYPASS_AUTH = false;

    public static function currentUser(): ?array
    {
        if (self::BYPASS_AUTH) {
            return [
                'id' => 1,
                'nom' => 'Mode Test',
                'role' => 'admin',
            ];
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return $_SESSION['user'] ?? null;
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

        // Base simple par rôle (à étendre selon les besoins)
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
            \Flight::redirect(BASE_URL . '/login');
            exit;
        }
    }

    public static function requirePermission(string $permission): void
    {
        if (!self::check()) {
            \Flight::redirect(BASE_URL . '/login');
            exit;
        }

        if (!self::can($permission)) {
            \Flight::halt(403, 'Accès refusé.');
        }
    }
}