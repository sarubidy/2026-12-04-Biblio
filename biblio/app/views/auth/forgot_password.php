<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié — Papeterie</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="icon" href="<?= BASE_URL ?>/assets/images/i7.png" type="image/png">
</head>
<body>
<?php
$values = $values ?? ['email' => ''];
$errors = $errors ?? ['email' => '', '_global' => ''];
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
            <p>Recevez un lien pour réinitialiser votre mot de passe</p>
        </div>

        <div class="login-body">
            <?php if (!empty($success)): ?>
                <div class="alert alert-success" role="alert">
                    Si un compte correspond à cette adresse, un lien de réinitialisation vous a été envoyé.
                    Pensez à vérifier vos courriers indésirables.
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

                <button type="submit" class="btn-login-submit">Envoyer le lien de réinitialisation</button>
            </form>

            <p class="text-muted small mt-3 mb-0">
                Le lien est valable 30 minutes et ne peut être utilisé qu'une seule fois.
            </p>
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
