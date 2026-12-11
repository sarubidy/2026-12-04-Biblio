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
        try { $stats['membres'] = (int)$pdo->query("SELECT COUNT(*) FROM membre WHERE deleted_at IS NULL")->fetchColumn(); } catch (Throwable $e) {}
        try { $stats['articles'] = (int)$pdo->query("SELECT COUNT(*) FROM produit WHERE deleted_at IS NULL")->fetchColumn(); } catch (Throwable $e) {}
        try { $stats['emprunts'] = (int)$pdo->query("SELECT COUNT(*) FROM commande")->fetchColumn(); } catch (Throwable $e) {}

        Flight::render('espace/index', [
            'user' => $user,
            'stats' => $stats
        ]);
    }

    public static function profil()
    {
        AuthGuard::requireLogin();
        $user = AuthGuard::currentUser();
        $pdo = Flight::db();
        $verifRepo = new EmailVerificationRepository($pdo);
        $pending = $verifRepo->findPendingChangeForMember((int)$user['id']);

        $success = '';
        if ((string)(Flight::request()->query['email_change'] ?? '') === 'resent') {
            $success = 'Un nouveau lien de vérification a été envoyé.';
        }

        Flight::render('espace/profil', [
            'user' => $user,
            'errors' => ['nom' => '', 'email' => '', 'current_password' => '', 'password' => '', 'confirm_password' => '', '_global' => ''],
            'success' => $success,
            'pendingEmail' => $pending['email'] ?? null,
        ]);
    }

    public static function updateProfil()
    {
        AuthGuard::requireLogin();
        $sessionUser = AuthGuard::currentUser();
        $req = Flight::request();
        $action = (string)($req->data->action ?? 'infos');

        $pdo = Flight::db();
        $repo = new UserRepository($pdo);
        $verifRepo = new EmailVerificationRepository($pdo);
        $fresh = $repo->findById((int)$sessionUser['id']);
        if (!$fresh) {
            Flight::redirect(BASE_URL . '/logout');
            return;
        }

        $errors = ['nom' => '', 'email' => '', 'current_password' => '', 'password' => '', 'confirm_password' => '', '_global' => ''];
        $success = '';

        if ($action === 'infos') {
            // Sécurité : on ne lit JAMAIS un champ "role" depuis la requête profil.
            $nom = trim((string)($req->data->nom ?? ''));
            $prenoms = trim((string)($req->data->prenoms ?? ''));
            $email = strtolower(trim((string)($req->data->email ?? '')));
            $telephone = trim((string)($req->data->telephone ?? ''));

            $emailChanged = strcasecmp($email, (string)$fresh['email']) !== 0;

            if ($nom === '') $errors['nom'] = 'Le nom est obligatoire.';
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Email invalide.';
            if ($emailChanged && $repo->emailExists($email, (int)$fresh['id'])) {
                $errors['email'] = 'Cet email est déjà utilisé.';
            }
            if ($emailChanged && $verifRepo->pendingChangeExistsForOtherMember($email, (int)$fresh['id'])) {
                $errors['email'] = 'Un changement vers cet email est déjà en attente pour un autre compte.';
            }

            $hasError = false;
            foreach ($errors as $m) { if ($m !== '') { $hasError = true; break; } }
            if (!$hasError) {
                // L'email actuel n'est jamais remplacé directement : la nouvelle adresse doit être vérifiée.
                $repo->updateProfile((int)$fresh['id'], $nom, $prenoms, $telephone);
                $_SESSION['user']['nom'] = $nom;
                $_SESSION['user']['prenoms'] = $prenoms;
                // Le rôle en session n'est jamais modifié ici.

                if ($emailChanged) {
                    EmailVerificationService::issue(
                        $pdo,
                        (int)$fresh['id'],
                        $email,
                        EmailVerificationRepository::PURPOSE_CHANGE
                    );
                    $success = 'Informations mises à jour. Un lien de vérification a été envoyé à ' . $email
                        . '. Votre adresse actuelle reste active jusqu\'à la confirmation.';
                } else {
                    $success = 'Informations mises à jour.';
                }

                $fresh = $repo->findById((int)$fresh['id']);
            }
        } elseif ($action === 'password') {
            $current = (string)($req->data->current_password ?? '');
            $password = (string)($req->data->password ?? '');
            $confirm = (string)($req->data->confirm_password ?? '');

            if ($current === '' || !password_verify($current, (string)$fresh['password_hash'])) {
                $errors['current_password'] = 'L\'ancien mot de passe est incorrect.';
            }
            if (strlen($password) < 8) $errors['password'] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
            if ($password !== $confirm) $errors['confirm_password'] = 'Les mots de passe ne correspondent pas.';

            $hasError = false;
            foreach ($errors as $m) { if ($m !== '') { $hasError = true; break; } }
            if (!$hasError) {
                $repo->updatePassword((int)$fresh['id'], password_hash($password, PASSWORD_DEFAULT));
                $success = 'Mot de passe mis à jour avec succès.';
            }
        } else {
            $errors['_global'] = 'Action invalide.';
        }

        $pending = $verifRepo->findPendingChangeForMember((int)$fresh['id']);

        Flight::render('espace/profil', [
            'user' => array_merge($sessionUser, [
                'nom' => $fresh['nom'] ?? $sessionUser['nom'],
                'prenoms' => $fresh['prenoms'] ?? ($sessionUser['prenoms'] ?? ''),
                'email' => $fresh['email'] ?? $sessionUser['email'],
                'role' => $sessionUser['role'] ?? 'utilisateur',
            ]),
            'errors' => $errors,
            'success' => $success,
            'pendingEmail' => $pending['email'] ?? null,
        ]);
    }
}
