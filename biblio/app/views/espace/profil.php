<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil — Papeterie</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        body { background: #f5f7fb; }
        .page-wrap { max-width: 980px; margin: 0 auto; padding: 28px 16px 40px; }
        .soft-card { background: #fff; border: 1px solid #e7eaf0; border-radius: 16px; box-shadow: 0 6px 18px rgba(15,23,42,.04); }
        .form-control { border-radius: 10px; padding: 10px 12px; }
        .btn-soft { border-radius: 10px; }
    </style>
</head>
<body>
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<?php $pendingEmail = $pendingEmail ?? null; ?>
<div class="page-wrap">
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Mon profil</h1>
        <p class="text-muted mb-0">Modifiez vos informations ou votre mot de passe. Le rôle ne peut pas être modifié ici.</p>
    </div>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php if (!empty($errors['_global'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errors['_global'], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php if (!empty($pendingEmail)): ?>
        <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                Changement d'adresse en attente : <strong><?= htmlspecialchars($pendingEmail, ENT_QUOTES, 'UTF-8') ?></strong>.
                Votre adresse actuelle reste active jusqu'à la confirmation.
            </div>
            <form method="post" action="<?= BASE_URL ?>/verify-email/resend-change" class="mb-0">
                <button type="submit" class="btn btn-sm btn-outline-dark">Renvoyer le lien</button>
            </form>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="soft-card p-4 h-100">
                <h2 class="h5 mb-3">Informations du compte</h2>
                <form method="post" action="<?= BASE_URL ?>/profil" novalidate>
                    <input type="hidden" name="action" value="infos">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="nom">Nom</label>
                        <input class="form-control" type="text" id="nom" name="nom" value="<?= htmlspecialchars($user['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                        <?php if (!empty($errors['nom'])): ?><div class="text-danger small mt-1"><?= htmlspecialchars($errors['nom'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="prenoms">Prénoms</label>
                        <input class="form-control" type="text" id="prenoms" name="prenoms" value="<?= htmlspecialchars($user['prenoms'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="email">E-mail</label>
                        <input class="form-control" type="email" id="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                        <div class="form-text">Une nouvelle adresse devra être confirmée par e-mail avant de remplacer l'ancienne.</div>
                        <?php if (!empty($errors['email'])): ?><div class="text-danger small mt-1"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Rôle</label>
                        <div><span class="badge text-bg-primary"><?= htmlspecialchars($user['role'] ?? 'utilisateur', ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="text-muted small ms-2">(non modifiable)</span></div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-soft">Enregistrer</button>
                </form>
            </div>
        </div>

        <div class="col-md-6">
            <div class="soft-card p-4 h-100">
                <h2 class="h5 mb-3">Changer le mot de passe</h2>
                <form method="post" action="<?= BASE_URL ?>/profil" novalidate>
                    <input type="hidden" name="action" value="password">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="current_password">Ancien mot de passe</label>
                        <input class="form-control" type="password" id="current_password" name="current_password" required>
                        <?php if (!empty($errors['current_password'])): ?><div class="text-danger small mt-1"><?= htmlspecialchars($errors['current_password'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="password">Nouveau mot de passe</label>
                        <input class="form-control" type="password" id="password" name="password" placeholder="Au moins 8 caractères" required>
                        <?php if (!empty($errors['password'])): ?><div class="text-danger small mt-1"><?= htmlspecialchars($errors['password'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="confirm_password">Confirmer le nouveau mot de passe</label>
                        <input class="form-control" type="password" id="confirm_password" name="confirm_password" required>
                        <?php if (!empty($errors['confirm_password'])): ?><div class="text-danger small mt-1"><?= htmlspecialchars($errors['confirm_password'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-outline-primary btn-soft">Mettre à jour le mot de passe</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
