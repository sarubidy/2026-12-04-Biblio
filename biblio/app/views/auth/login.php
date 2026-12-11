<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Papeterie</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="icon" href="<?= BASE_URL ?>/assets/images/i7.png" type="image/png">
</head>
<body>
<?php
$error = $error ?? '';
$email = $email ?? '';
$unverified = $unverified ?? false;
?>

    <div class="login-page">
        <div class="login-card">
            <!-- Header avec logo -->
            <div class="login-header">
                <a href="<?= BASE_URL ?>/">
                    <img src="<?= BASE_URL ?>/assets/images/i7.png" alt="Logo Papeterie">
                </a>
                <h3>Bienvenue !</h3>
                <p>Papeterie</p>
            </div>

            <!-- Formulaire -->
            <div class="login-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($unverified)): ?>
                    <div class="alert alert-warning" role="alert">
                        <a href="<?= BASE_URL ?>/verify-email/resend?email=<?= urlencode($email) ?>">
                            Renvoyer le lien de vérification
                        </a>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= BASE_URL ?>/login" novalidate>
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Adresse email</label>
                        <input type="email" id="email" name="email" class="form-control"
                               placeholder="exemple@email.com" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Mot de passe</label>
                        <input type="password" id="password" name="password" class="form-control"
                               placeholder="••••••••" required>
                    </div>

                    <div class="mb-3 text-end">
                        <a href="<?= BASE_URL ?>/forgot-password" style="font-size: 0.9rem;">Mot de passe oublié ?</a>
                    </div>

                    <button type="submit" class="btn-login-submit">
                        Se connecter
                    </button>
                </form>

                <div class="divider-text">
                    <span>ou</span>
                </div>
            </div>

            <!-- Footer -->
            <div class="login-footer">
                <p class="mb-1">Vous n'avez pas de compte ?</p>
                <a href="<?= BASE_URL ?>/register">Créer un compte gratuitement →</a>
                <br><br>
                <a href="<?= BASE_URL ?>/" style="font-size: 0.85rem; color: #888;">← Retour à l'accueil</a>
            </div>
        </div>
    </div>

    <script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
