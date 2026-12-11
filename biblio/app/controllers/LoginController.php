<?php

class LoginController
{
    public static function showLogin() {
        Flight::render('auth/login', [
            'error' => '',
            'email' => ''
        ]);
    }

    public static function verifyLogin()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $pdo = Flight::db();
        $repo = new UserRepository($pdo);
        $svc = new UserService($repo);

        $req = Flight::request();
        $email = trim((string)($req->data->email ?? ''));
        $password = (string)($req->data->password ?? '');

        if ($email === '' || $password === '') {
            Flight::render('auth/login', [
                'error' => 'Veuillez renseigner l\'email et le mot de passe.',
                'email' => $email
            ]);
            return;
        }

        $user = $svc->login($email, $password);
        if (!$user) {
            Flight::render('auth/login', [
                'error' => 'Email ou mot de passe incorrect.',
                'email' => $email
            ]);
            return;
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'nom' => $user['nom'],
            'prenoms' => $user['prenoms'] ?? ($user['prenom'] ?? ''),
            'email' => $user['email'],
            'role' => $user['role'] ?? 'utilisateur'
        ];
        $preferences = new \App\Repositories\UserPreferenceRepository($pdo);
        $_SESSION['locale'] = $preferences->get((int) $user['id'], 'language', 'fr');

        // Redirection vers l'espace dédié au rôle
        Flight::redirect(BASE_URL . '/espace');
    }

    public static function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
        session_destroy();
        Flight::redirect(BASE_URL . '/');
    }
}

