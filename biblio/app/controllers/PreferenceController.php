<?php

namespace App\Controllers;

use App\Repositories\UserPreferenceRepository;
use App\Services\AuthGuard;
use Flight;

class PreferenceController
{
    public function updateLanguage(): void
    {
        AuthGuard::requireLogin();
        $user = AuthGuard::currentUser();
        $request = Flight::request();
        $language = (string) ($request->data['langue'] ?? '');
        if (!in_array($language, ['fr', 'en'], true)) {
            Flight::halt(400, 'Langue non prise en charge.');
            return;
        }

        $preferences = new UserPreferenceRepository(Flight::db());
        $preferences->save((int) $user['id'], 'language', $language);
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['locale'] = $language;

        $returnTo = (string) ($request->data['retour'] ?? '');
        $path = parse_url($returnTo, PHP_URL_PATH);
        $query = parse_url($returnTo, PHP_URL_QUERY);
        $basePath = rtrim(BASE_URL, '/');
        $validPath = is_string($path)
            && str_starts_with($path, '/')
            && !str_starts_with($path, '//')
            && ($basePath === '' || $path === $basePath || str_starts_with($path, $basePath . '/'));
        $target = $validPath ? $path . ($query ? '?' . $query : '') : BASE_URL . '/espace';
        Flight::redirect($target);
    }
}
