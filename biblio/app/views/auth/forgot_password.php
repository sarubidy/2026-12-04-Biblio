<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation du mot de passe — Papeterie</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="icon" href="<?= BASE_URL ?>/assets/images/i7.png" type="image/png">
</head>
<body>
<?php
$values = $values ?? ['email' => '', 'telephone' => ''];
$errors = $errors ?? ['email' => '', 'telephone' => '', 'password' => '', 'confirm_password' => '', '_global' => ''];
$success = $success ?? false;

function fp_error($errors, $key) {
    if (!empty($errors[$key])) {
        return '<div class="text-danger small mt-1">' . htmlspecialchars($errors[$key], ENT_QUOTES, 'UTF-8') . '</div>';
    }
    return '';
}
function fp_old($values, $key) {
    return htmlspecialchars((string)($values[$key] ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<div class="login-page">
    <div class="login-card">
        <div class="login-header">
            <a href="<?= BASE_URL ?>/">
                <img src="<?= BASE_URL ?>/assets/images/i7.png" alt="Logo">
            </a>
            <h3>Mot de passe oublié</h3>
            <p>Réinitialisez votre mot de passe Papeterie</p>
        </div>

        <div class="login-body">
            <?php if (!empty($success)): ?>
                <div class="alert alert-success" role="alert">
                    Mot de passe réinitialisé avec succès. Vous pouvez maintenant vous connecter.
                </div>
            <?php endif; ?>

            <?php if (!empty($errors['_global'])): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($errors['_global'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= BASE_URL ?>/forgot-password" novalidate>
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Adresse email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="exemple@email.com"
                           value="<?= fp_old($values, 'email') ?>" required>
                    <?= fp_error($errors, 'email') ?>
                </div>

                <div class="mb-3">
                    <label for="telephone" class="form-label fw-semibold">Téléphone (vérification)</label>
                    <input type="text" id="telephone" name="telephone" class="form-control" placeholder="Ex: 0340000000"
                           value="<?= fp_old($values, 'telephone') ?>" required>
                    <?= fp_error($errors, 'telephone') ?>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Nouveau mot de passe</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Au moins 8 caractères" required>
                    <?= fp_error($errors, 'password') ?>
                </div>

                <div class="mb-3">
                    <label for="confirm_password" class="form-label fw-semibold">Confirmer le nouveau mot de passe</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Retapez le mot de passe" required>
                    <?= fp_error($errors, 'confirm_password') ?>
                </div>

                <button type="submit" class="btn-login-submit">Réinitialiser le mot de passe</button>
            </form>
        </div>

        <div class="login-footer">
            <p class="mb-1"><a href="<?= BASE_URL ?>/login">← Retour à la connexion</a></p>
            <p class="mb-0"><a href="<?= BASE_URL ?>/register">Créer un compte</a></p>
        </div>
    </div>
</div>

<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
