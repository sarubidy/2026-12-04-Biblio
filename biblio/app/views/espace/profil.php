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
        .page-wrap { max-width: 900px; margin: 0 auto; padding: 28px 16px 40px; }
        .soft-card { background: #fff; border: 1px solid #e7eaf0; border-radius: 16px; box-shadow: 0 6px 18px rgba(15,23,42,.04); }
        .form-control { border-radius: 10px; padding: 10px 12px; }
        .btn-soft { border-radius: 10px; }
        .info-label { color: #6b7280; font-size: .85rem; margin-bottom: 2px; }
        .info-value { font-weight: 600; color: #1f2937; }
    </style>
</head>
<body>
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="page-wrap">
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Mon profil</h1>
        <p class="text-muted mb-0">Consultez vos informations et modifiez votre mot de passe.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="soft-card p-4 h-100">
                <h2 class="h5 mb-3">Informations du compte</h2>
                <div class="mb-3"><div class="info-label">Nom</div><div class="info-value"><?= htmlspecialchars($user['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                <div class="mb-3"><div class="info-label">Prénoms</div><div class="info-value"><?= htmlspecialchars($user['prenoms'] ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                <div class="mb-3"><div class="info-label">Email</div><div class="info-value"><?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                <div class="mb-0"><div class="info-label">Rôle</div><div class="info-value"><span class="badge text-bg-primary"><?= htmlspecialchars($user['role'] ?? 'utilisateur', ENT_QUOTES, 'UTF-8') ?></span></div></div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="soft-card p-4">
                <h2 class="h5 mb-3">Changer le mot de passe</h2>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success">Mot de passe mis à jour avec succès.</div>
                <?php endif; ?>
                <?php if (!empty($errors['_global'])): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($errors['_global'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>

                <form method="post" action="<?= BASE_URL ?>/profil" novalidate>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="password">Nouveau mot de passe</label>
                        <input class="form-control" type="password" id="password" name="password" placeholder="Au moins 8 caractères" required>
                        <?php if (!empty($errors['password'])): ?><div class="text-danger small mt-1"><?= htmlspecialchars($errors['password'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="confirm_password">Confirmer le mot de passe</label>
                        <input class="form-control" type="password" id="confirm_password" name="confirm_password" placeholder="Retapez le mot de passe" required>
                        <?php if (!empty($errors['confirm_password'])): ?><div class="text-danger small mt-1"><?= htmlspecialchars($errors['confirm_password'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-primary btn-soft">Mettre à jour</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
