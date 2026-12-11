<?php
$values = $values ?? ['email' => ''];
$errors = $errors ?? ['email' => '', '_global' => ''];
$success = $success ?? false;

function v_resend_e($v): string
{
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Renvoyer le lien de vérification — Papeterie</title>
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
                <h3>Renvoyer le lien</h3>
                <p>Papeterie</p>
            </div>

            <div class="login-body">
                <?php if ($success): ?>
                    <div class="alert alert-success" role="alert">
                        Si un compte non vérifié correspond à cette adresse, un nouveau lien de vérification
                        vient d'être envoyé.
                    </div>
                    <a href="<?= BASE_URL ?>/login" class="btn btn-primary w-100">Retour à la connexion</a>
                <?php else: ?>
                    <p class="text-muted small">
                        Saisissez l'adresse e-mail utilisée lors de l'inscription pour recevoir un nouveau lien.
                    </p>

                    <?php if (!empty($errors['_global'])): ?>
                        <div class="alert alert-danger" role="alert"><?= v_resend_e($errors['_global']) ?></div>
                    <?php endif; ?>

                    <form method="post" action="<?= BASE_URL ?>/verify-email/resend" novalidate>
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Adresse email</label>
                            <input type="email" id="email" name="email" class="form-control"
                                   placeholder="exemple@email.com"
                                   value="<?= v_resend_e($values['email'] ?? '') ?>" required>
                            <?php if (!empty($errors['email'])): ?>
                                <div class="text-danger small mt-1"><?= v_resend_e($errors['email']) ?></div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn-login-submit">Envoyer un nouveau lien</button>
                    </form>

                    <div class="divider-text"><span>ou</span></div>
                <?php endif; ?>
            </div>

            <div class="login-footer">
                <a href="<?= BASE_URL ?>/login">← Retour à la connexion</a>
                <br><br>
                <a href="<?= BASE_URL ?>/" style="font-size: 0.85rem; color: #888;">← Retour à l'accueil</a>
            </div>
        </div>
    </div>

    <script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
