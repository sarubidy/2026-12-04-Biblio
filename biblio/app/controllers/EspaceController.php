<?php

use App\Services\AuthGuard;

class EspaceController
{
    public static function index()
    {
        AuthGuard::requireLogin();
        $user = AuthGuard::currentUser();

        $pdo = Flight::db();
        $stats = [
            'membres' => 0,
            'articles' => 0,
            'emprunts' => 0,
        ];
        try { $stats['membres'] = (int)$pdo->query("SELECT COUNT(*) FROM membre")->fetchColumn(); } catch (Throwable $e) {}
        try { $stats['articles'] = (int)$pdo->query("SELECT COUNT(*) FROM livre")->fetchColumn(); } catch (Throwable $e) {}
        try { $stats['emprunts'] = (int)$pdo->query("SELECT COUNT(*) FROM emprunt")->fetchColumn(); } catch (Throwable $e) {}

        Flight::render('espace/index', [
            'user' => $user,
            'stats' => $stats
        ]);
    }

    public static function profil()
    {
        AuthGuard::requireLogin();
        $user = AuthGuard::currentUser();
        Flight::render('espace/profil', [
            'user' => $user,
            'errors' => ['password' => '', 'confirm_password' => '', '_global' => ''],
            'success' => false
        ]);
    }

    public static function updateProfil()
    {
        AuthGuard::requireLogin();
        $user = AuthGuard::currentUser();
        $req = Flight::request();
        $password = (string)($req->data->password ?? '');
        $confirm = (string)($req->data->confirm_password ?? '');
        $errors = ['password' => '', 'confirm_password' => '', '_global' => ''];

        if (strlen($password) < 8) $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        if ($password !== $confirm) $errors['confirm_password'] = 'Les mots de passe ne correspondent pas.';

        $hasError = false;
        foreach ($errors as $m) { if ($m !== '') { $hasError = true; break; } }

        if ($hasError) {
            Flight::render('espace/profil', ['user' => $user, 'errors' => $errors, 'success' => false]);
            return;
        }

        $pdo = Flight::db();
        $repo = new UserRepository($pdo);
        $repo->updatePassword((int)$user['id'], password_hash($password, PASSWORD_DEFAULT));

        Flight::render('espace/profil', [
            'user' => $user,
            'errors' => ['password' => '', 'confirm_password' => '', '_global' => ''],
            'success' => true
        ]);
    }
}
