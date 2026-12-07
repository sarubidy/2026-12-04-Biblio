<?php

namespace App\Services;

use Flight;

class AuthGuard
{
    // Passer à false quand ta binôme active le filtrage par rôle
    public const BYPASS_AUTH = true;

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