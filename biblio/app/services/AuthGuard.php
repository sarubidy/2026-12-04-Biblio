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

    public static function can(string $permission): bool
    {
        if (self::BYPASS_AUTH) {
            return true;
        }

        $user = self::currentUser();
        if (!$user) {
            return false;
        }

        // À relier aux rôles/permissions définis par ta binôme
        return true;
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