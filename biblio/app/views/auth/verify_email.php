<?php
$success = $success ?? false;
$invalid = $invalid ?? false;
$message = $message ?? '';
$email = $email ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification de l'adresse — Papeterie</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="icon" href="<?= BASE_URL ?>/assets/images/i7.png" type="image/png">
</head>
<body>
    <div class="login-page">
        <div class="login-card">
            <div class="login-header">
                <a href="<?= BASE_URL ?>/">
                    <img src="<?= BASE_URL ?>/assets/images/i7.png" alt="Logo Papeterie">
                </a>
                <h3>Vérification de l'adresse e-mail</h3>
                <p>Papeterie</p>
            </div>

            <div class="login-body">
                <div class="alert <?= $success ? 'alert-success' : 'alert-danger' ?>" role="alert">
                    <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                </div>

                <?php if ($success): ?>
                    <a href="<?= BASE_URL ?>/login" class="btn btn-primary w-100">Se connecter</a>
                <?php elseif ($invalid): ?>
                    <a href="<?= BASE_URL ?>/verify-email/resend" class="btn btn-primary w-100">Demander un nouveau lien</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/profil" class="btn btn-outline-primary w-100">Retour au profil</a>
                <?php endif; ?>
            </div>

            <div class="login-footer">
                <a href="<?= BASE_URL ?>/" style="font-size: 0.85rem; color: #888;">← Retour à l'accueil</a>
            </div>
        </div>
    </div>

    <script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
