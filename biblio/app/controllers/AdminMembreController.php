<?php

use App\Services\AuthGuard;

class AdminMembreController
{
    private static function ensureAdmin(): void
    {
        AuthGuard::requireLogin();
        if (!AuthGuard::hasRole('administrateur')) {
            Flight::halt(403, 'Accès refusé. Réservé à l\'administrateur.');
        }
    }

    private static function repo(): UserRepository
    {
        return new UserRepository(Flight::db());
    }

    public static function index()
    {
        self::ensureAdmin();
        $repo = self::repo();
        $sort = (string)($_GET['sort'] ?? 'id');
        $dir = strtoupper((string)($_GET['dir'] ?? 'DESC'));
        $roles = $repo->getRoles();
        $roleId = (int)($_GET['role'] ?? 0);
        if (!in_array($roleId, array_map('intval', array_column($roles, 'id')), true)) {
            $roleId = 0; // rôle inconnu : pas de filtre
        }
        $filters = [
            'q' => trim((string)($_GET['q'] ?? '')),
            'role' => $roleId ?: '',
            'sort' => in_array($sort, ['id', 'nom', 'prenoms', 'email', 'telephone', 'role'], true) ? $sort : 'id',
            'dir' => $dir === 'ASC' ? 'ASC' : 'DESC',
        ];

        Flight::render('admin/membres/index', [
            'membres' => $repo->search([
                'q' => $filters['q'],
                'role_id' => $roleId,
                'sort' => $filters['sort'],
                'dir' => $filters['dir'],
            ]),
            'roles' => $roles,
            'filters' => $filters,
            'user' => AuthGuard::currentUser(),
            'success' => $_GET['success'] ?? '',
            'error' => $_GET['error'] ?? ''
        ]);
    }

    public static function create()
    {
        self::ensureAdmin();
        $repo = self::repo();
        Flight::render('admin/membres/form', [
            'mode' => 'create',
            'membre' => ['id' => '', 'nom' => '', 'prenoms' => '', 'email' => '', 'telephone' => '', 'role_id' => 1],
            'roles' => $repo->getRoles(),
            'errors' => [],
            'user' => AuthGuard::currentUser()
        ]);
    }

    public static function store()
    {
        self::ensureAdmin();
        $repo = self::repo();
        $svc = new UserService($repo);
        $req = Flight::request();

        $data = [
            'nom' => trim((string)($req->data->nom ?? '')),
            'prenom' => trim((string)($req->data->prenom ?? '')),
            'email' => trim((string)($req->data->email ?? '')),
            'telephone' => Validator::normalizeTelephone($req->data->telephone ?? ''),
            'password' => (string)($req->data->password ?? ''),
            'confirm_password' => (string)($req->data->confirm_password ?? ''),
            'role_id' => (int)($req->data->role_id ?? 1),
        ];

        $input = $data;
        $res = Validator::validateRegister($input, $repo);
        $errors = $res['errors'];

        $allowedRoles = array_column($repo->getRoles(), 'id');
        if (!in_array($data['role_id'], array_map('intval', $allowedRoles), true)) {
            $errors['_global'] = 'Rôle invalide.';
        }

        $hasError = false;
        foreach ($errors as $msg) { if ($msg !== '') { $hasError = true; break; } }

        if ($hasError) {
            Flight::render('admin/membres/form', [
                'mode' => 'create',
                'membre' => ['id' => '', 'nom' => $data['nom'], 'prenoms' => $data['prenom'], 'email' => $data['email'], 'telephone' => $data['telephone'], 'role_id' => $data['role_id']],
                'roles' => $repo->getRoles(),
                'errors' => $errors,
                'user' => AuthGuard::currentUser()
            ]);
            return;
        }

        $repo->create($res['values']['nom'], $res['values']['prenom'], $res['values']['email'], password_hash($data['password'], PASSWORD_DEFAULT), $res['values']['telephone'], $data['role_id'], date('Y-m-d H:i:s'));
        Flight::redirect(BASE_URL . '/admin/membres?success=created');
    }

    public static function show($id)
    {
        self::ensureAdmin();
        $repo = self::repo();
        $membre = $repo->findById((int)$id);
        if (!$membre) {
            Flight::notFound();
            return;
        }

        Flight::render('admin/membres/show', [
            'membre' => $membre,
            'user' => AuthGuard::currentUser()
        ]);
    }

    public static function edit($id)
    {
        self::ensureAdmin();
        $repo = self::repo();
        $membre = $repo->findById((int)$id);
        if (!$membre) {
            Flight::notFound();
            return;
        }

        Flight::render('admin/membres/form', [
            'mode' => 'edit',
            'membre' => $membre,
            'roles' => $repo->getRoles(),
            'errors' => [],
            'user' => AuthGuard::currentUser()
        ]);
    }

    public static function update($id)
    {
        self::ensureAdmin();
        $repo = self::repo();
        $id = (int)$id;
        $existing = $repo->findById($id);
        if (!$existing) {
            Flight::notFound();
            return;
        }

        $req = Flight::request();
        $nom = trim((string)($req->data->nom ?? ''));
        $prenom = trim((string)($req->data->prenom ?? ''));
        $email = trim((string)($req->data->email ?? ''));
        $telephone = Validator::normalizeTelephone($req->data->telephone ?? '');
        $roleId = (int)($req->data->role_id ?? 1);
        $password = (string)($req->data->password ?? '');
        $confirm = (string)($req->data->confirm_password ?? '');

        $errors = ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => '', 'password' => '', 'confirm_password' => '', '_global' => ''];
        if (mb_strlen($nom) < 2) $errors['nom'] = "Le nom doit contenir au moins 2 caractères.";
        if (mb_strlen($prenom) < 2) $errors['prenom'] = "Le prénom doit contenir au moins 2 caractères.";
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = "Email invalide.";
        elseif ($repo->emailExistsExceptId($email, $id)) $errors['email'] = "Cet email est déjà utilisé.";
        if ($telephone === '' || strlen($telephone) < 8 || strlen($telephone) > 15 || !preg_match('/^[0-9]+$/', $telephone)) {
            $errors['telephone'] = "Le téléphone doit contenir entre 8 et 15 chiffres.";
        }
        $allowedRoles = array_map('intval', array_column($repo->getRoles(), 'id'));
        if (!in_array($roleId, $allowedRoles, true)) $errors['_global'] = 'Rôle invalide.';

        if ($password !== '' || $confirm !== '') {
            if (strlen($password) < 8) $errors['password'] = "Le mot de passe doit contenir au moins 8 caractères.";
            if ($password !== $confirm) $errors['confirm_password'] = "Les mots de passe ne correspondent pas.";
        }

        $hasError = false;
        foreach ($errors as $msg) { if ($msg !== '') { $hasError = true; break; } }

        if ($hasError) {
            Flight::render('admin/membres/form', [
                'mode' => 'edit',
                'membre' => ['id' => $id, 'nom' => $nom, 'prenoms' => $prenom, 'email' => $email, 'telephone' => $telephone, 'role_id' => $roleId],
                'roles' => $repo->getRoles(),
                'errors' => $errors,
                'user' => AuthGuard::currentUser()
            ]);
            return;
        }

        $repo->update($id, $nom, $prenom, $email, $telephone, $roleId);
        if ($password !== '') {
            $repo->updatePassword($id, password_hash($password, PASSWORD_DEFAULT));
        }

        Flight::redirect(BASE_URL . '/admin/membres?success=updated');
    }

    public static function delete($id)
    {
        self::ensureAdmin();
        $repo = self::repo();
        $id = (int)$id;
        $current = AuthGuard::currentUser();
        if ($current && (int)$current['id'] === $id) {
            Flight::redirect(BASE_URL . '/admin/membres?success=forbidden');
            return;
        }
        $repo->delete($id);
        Flight::redirect(BASE_URL . '/admin/membres?success=deleted');
    }

    /** Suppression définitive d'un membre : réservée à l'administrateur. */
    public static function hardDelete($id)
    {
        self::ensureAdmin();
        $repo = self::repo();
        $id = (int)$id;
        $current = AuthGuard::currentUser();
        if ($current && (int)$current['id'] === $id) {
            Flight::redirect(BASE_URL . '/admin/membres?error=' . urlencode('Vous ne pouvez pas supprimer définitivement votre propre compte.'));
            return;
        }
        $nb = $repo->countCommandesForMembre($id);
        if ($nb > 0) {
            Flight::redirect(BASE_URL . '/admin/membres?error=' . urlencode("Impossible de supprimer définitivement : ce membre a {$nb} commande(s)."));
            return;
        }
        $repo->hardDelete($id);
        Flight::redirect(BASE_URL . '/admin/membres?success=purged');
    }
}
