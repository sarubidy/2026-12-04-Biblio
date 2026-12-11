<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

function e($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function cls_invalid($errors, $field){ return ($errors[$field] ?? '') !== '' ? 'is-invalid' : ''; }


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — Papeterie</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="icon" href="<?= BASE_URL ?>/assets/images/i7.png" type="image/png">
</head>
<body>

    <div class="register-page">
        <div class="register-card">
            <!-- Header avec logo -->
            <div class="login-header">
                    <img src="<?= BASE_URL ?>/assets/images/i7.png" alt="Logo Papeterie">
                <h3>Créer un compte</h3>
                <p>Papeterie</p>
            </div>

            <!-- Formulaire -->
            <div class="login-body">

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success rounded-3">
                        Inscription réussie. Un lien de vérification a été envoyé à votre adresse e-mail.
                        Vous pourrez vous connecter après avoir cliqué sur ce lien.
                        <div class="mt-2 small">
                            <a href="<?= BASE_URL ?>/verify-email/resend">Je n'ai pas reçu le lien</a>
                        </div>
                    </div>
                <?php endif; ?>

                <form id="registerForm" method="post" action="<?= BASE_URL ?>/register"
      data-validate-url="<?= BASE_URL ?>/api/validate/register" novalidate>
                    <div id="formStatus" class="alert d-none"></div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nom" class="form-label fw-semibold">Nom</label>
                            <input id="nom" name="nom" class="form-control <?= cls_invalid($errors,'nom') ?>" 
                                   value="<?= e($values['nom'] ?? '') ?>" placeholder="Votre nom">
                            <div class="invalid-feedback" id="nomError"><?= e($errors['nom'] ?? '') ?></div>
                        </div>

                        <div class="col-md-6">
                            <label for="prenom" class="form-label fw-semibold">Prénom</label>
                            <input id="prenom" name="prenom" class="form-control <?= cls_invalid($errors,'prenom') ?>" 
                                   value="<?= e($values['prenom'] ?? '') ?>" placeholder="Votre prénom">
                            <div class="invalid-feedback" id="prenomError"><?= e($errors['prenom'] ?? '') ?></div>
                        </div>
                    </div>

                    <div class="mb-3 mt-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input id="email" name="email" type="email" class="form-control <?= cls_invalid($errors,'email') ?>" 
                               value="<?= e($values['email'] ?? '') ?>" placeholder="exemple@email.com">
                        <div class="invalid-feedback" id="emailError"><?= e($errors['email'] ?? '') ?></div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">Mot de passe</label>
                            <input id="password" name="password" type="password" class="form-control <?= cls_invalid($errors,'password') ?>" 
                                   placeholder="••••••••">
                            <div class="invalid-feedback" id="passwordError"><?= e($errors['password'] ?? '') ?></div>
                        </div>

                        <div class="col-md-6">
                            <label for="confirm_password" class="form-label fw-semibold">Confirmation</label>
                            <input id="confirm_password" name="confirm_password" type="password" class="form-control <?= cls_invalid($errors,'confirm_password') ?>" 
                                   placeholder="••••••••">
                            <div class="invalid-feedback" id="confirmPasswordError"><?= e($errors['confirm_password'] ?? '') ?></div>
                        </div>
                    </div>

                    <div class="mb-3 mt-3">
                        <label for="telephone" class="form-label fw-semibold">Téléphone</label>
                        <input id="telephone" name="telephone" class="form-control <?= cls_invalid($errors,'telephone') ?>" 
                               value="<?= e($values['telephone'] ?? '') ?>" placeholder="+213 555 123 456">
                        <div class="invalid-feedback" id="telephoneError"><?= e($errors['telephone'] ?? '') ?></div>
                    </div>

                    <button class="btn-login-submit" type="submit">S'inscrire</button>
                </form>

                <script src="<?= BASE_URL ?>/assets/js/validation-ajax.js" defer></script>
            </div>

            <!-- Footer -->
            <div class="login-footer">
                <p class="mb-1">Vous avez déjà un compte ?</p>
                <a href="<?= BASE_URL ?>/login">Se connecter →</a>
                <br><br>
                <a href="<?= BASE_URL ?>/" style="font-size: 0.85rem; color: #888;">← Retour à l'accueil</a>
            </div>
        </div>
    </div>

    <script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
