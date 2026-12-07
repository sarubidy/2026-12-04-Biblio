<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= ($mode ?? '') === 'edit' ? 'Modifier un membre' : 'Créer un membre' ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
    <style>
        body { background: #f5f7fb; color: #1f2937; }
        .admin-shell { max-width: 920px; margin: 0 auto; padding: 32px 16px; }
        .admin-top { background: #fff; border: 1px solid #e5e7eb; border-radius: 16px; padding: 24px; box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04); }
        .admin-title { font-size: 1.7rem; font-weight: 700; margin: 0; }
        .admin-sub { color: #6b7280; margin: 6px 0 0; }
        .card-soft { border: 1px solid #e5e7eb; border-radius: 16px; box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04); }
        .form-label { font-weight: 600; color: #374151; }
        .form-control, .form-select { border-radius: 10px; padding: 10px 12px; border-color: #d1d5db; }
        .form-control:focus, .form-select:focus { box-shadow: 0 0 0 .2rem rgba(59,130,246,.12); border-color: #93c5fd; }
        .btn-soft { border-radius: 10px; padding: 10px 16px; }
        .section-note { background: #f8fafc; border: 1px solid #e5e7eb; border-radius: 12px; padding: 14px 16px; color: #6b7280; font-size: 0.95rem; }
    </style>
</head>
<body>
<?php
$membre = $membre ?? [];
$errors = $errors ?? [];
$roles = $roles ?? [];
$isEdit = ($mode ?? '') === 'edit';
$action = $isEdit ? (BASE_URL . '/admin/membres/' . (int)$membre['id'] . '/edit') : (BASE_URL . '/admin/membres/create');
function af($arr, $k){ return htmlspecialchars((string)($arr[$k] ?? ''), ENT_QUOTES, 'UTF-8'); }
function aerr($errors, $k){ return !empty($errors[$k]) ? '<div class="text-danger small mt-1">'.htmlspecialchars($errors[$k], ENT_QUOTES, 'UTF-8').'</div>' : ''; }
?>
<div class="admin-shell">
    <div class="admin-top mb-4">
        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
            <div>
                <p class="text-uppercase text-muted small mb-2 fw-semibold">Administration</p>
                <h1 class="admin-title"><?= $isEdit ? 'Modifier un membre' : 'Nouveau membre' ?></h1>
                <p class="admin-sub"><?= $isEdit ? 'Mettez à jour les informations du compte et son rôle.' : 'Créez un compte et assignez-lui un rôle.' ?></p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a class="btn btn-outline-secondary btn-soft" href="<?= BASE_URL ?>/admin/membres">Retour</a>
                <a class="btn btn-outline-danger btn-soft" href="<?= BASE_URL ?>/logout">Déconnexion</a>
            </div>
        </div>
    </div>

    <?php if (!empty($errors['_global'])): ?>
        <div class="alert alert-danger border-0 shadow-sm"><?= htmlspecialchars($errors['_global'], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <div class="card card-soft">
        <div class="card-body p-4 p-md-5">
            <div class="section-note mb-4">
                Rôles disponibles : <strong>utilisateur</strong>, <strong>gestionnaire</strong>, <strong>administrateur</strong> (le visiteur est un utilisateur non connecté).
            </div>

            <form method="post" action="<?= $action ?>" novalidate>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="nom">Nom</label>
                        <input class="form-control" id="nom" name="nom" value="<?= af($membre, 'nom') ?>" placeholder="Nom" required>
                        <?= aerr($errors, 'nom') ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="prenom">Prénoms</label>
                        <input class="form-control" id="prenom" name="prenom" value="<?= af($membre, 'prenoms') ?>" placeholder="Prénoms" required>
                        <?= aerr($errors, 'prenom') ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" type="email" id="email" name="email" value="<?= af($membre, 'email') ?>" placeholder="exemple@email.com" required>
                        <?= aerr($errors, 'email') ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="telephone">Téléphone</label>
                        <input class="form-control" id="telephone" name="telephone" value="<?= af($membre, 'telephone') ?>" placeholder="0340000000" required>
                        <?= aerr($errors, 'telephone') ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="role_id">Rôle</label>
                        <select class="form-select" id="role_id" name="role_id" required>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= (int)$role['id'] ?>" <?= ((int)($membre['role_id'] ?? 1) === (int)$role['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($role['nom'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 d-none d-md-block"></div>

                    <div class="col-12 pt-2">
                        <hr class="my-2">
                        <p class="text-muted small mb-0"><?= $isEdit ? 'Laissez le mot de passe vide si vous ne souhaitez pas le changer.' : 'Définissez un mot de passe pour ce compte.' ?></p>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="password"><?= $isEdit ? 'Nouveau mot de passe (optionnel)' : 'Mot de passe' ?></label>
                        <input class="form-control" type="password" id="password" name="password" placeholder="Au moins 8 caractères" <?= $isEdit ? '' : 'required' ?>>
                        <?= aerr($errors, 'password') ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="confirm_password">Confirmation du mot de passe</label>
                        <input class="form-control" type="password" id="confirm_password" name="confirm_password" placeholder="Retapez le mot de passe" <?= $isEdit ? '' : 'required' ?>>
                        <?= aerr($errors, 'confirm_password') ?>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2 flex-wrap">
                    <button type="submit" class="btn btn-primary btn-soft"><?= $isEdit ? 'Enregistrer les modifications' : 'Créer le membre' ?></button>
                    <a href="<?= BASE_URL ?>/admin/membres" class="btn btn-outline-secondary btn-soft">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
