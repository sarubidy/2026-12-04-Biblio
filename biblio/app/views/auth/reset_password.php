<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau mot de passe — Papeterie</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="icon" href="<?= BASE_URL ?>/assets/images/i7.png" type="image/png">
</head>
<body>
<?php
$token = $token ?? '';
$valid = $valid ?? false;
$errors = $errors ?? ['password' => '', 'confirm_password' => '', '_global' => ''];
$success = $success ?? false;

function rp_error($errors, $key) {
    if (!empty($errors[$key])) {
        return '<div class="text-danger small mt-1">' . htmlspecialchars($errors[$key], ENT_QUOTES, 'UTF-8') . '</div>';
    }
    return '';
}
?>

<div class="login-page">
    <div class="login-card">
        <div class="login-header">
            <a href="<?= BASE_URL ?>/">
                <img src="<?= BASE_URL ?>/assets/images/i7.png" alt="Logo">
            </a>
            <h3>Nouveau mot de passe</h3>
            <p>Choisissez un nouveau mot de passe pour votre compte</p>
        </div>

        <div class="login-body">
            <?php if (!empty($success)): ?>
                <div class="alert alert-success" role="alert">
                    Votre mot de passe a été modifié avec succès. Vous pouvez maintenant vous connecter.
                </div>
                <a class="btn-login-submit d-block text-center text-decoration-none" href="<?= BASE_URL ?>/login">Se connecter</a>
            <?php elseif (empty($valid)): ?>
                <div class="alert alert-danger" role="alert">
                    Ce lien de réinitialisation est invalide, déjà utilisé ou expiré.
                    Merci de refaire une demande de mot de passe oublié.
                </div>
                <a class="btn-login-submit d-block text-center text-decoration-none" href="<?= BASE_URL ?>/forgot-password">Demander un nouveau lien</a>
            <?php else: ?>
                <form method="post" action="<?= BASE_URL ?>/reset-password" novalidate>
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Nouveau mot de passe</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Au moins 8 caractères" required>
                        <?= rp_error($errors, 'password') ?>
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label fw-semibold">Confirmer le nouveau mot de passe</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Retapez le mot de passe" required>
                        <?= rp_error($errors, 'confirm_password') ?>
                    </div>

                    <button type="submit" class="btn-login-submit">Enregistrer le nouveau mot de passe</button>
                </form>
            <?php endif; ?>
        </div>

        <div class="login-footer">
            <p class="mb-0"><a href="<?= BASE_URL ?>/login">← Retour à la connexion</a></p>
        </div>
    </div>
</div>

<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
