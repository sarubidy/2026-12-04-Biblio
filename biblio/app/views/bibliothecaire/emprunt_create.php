<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Valider un commande</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <h2 class="mb-3">Valider un nouvel commande</h2>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/commandes" class="card p-4">
        <div class="mb-3">
            <label class="form-label fw-bold">Membre commandeeur</label>
            <select name="id_membre" class="form-select" required>
                <option value="">-- Choisir un membre --</option>
                <?php foreach ($membres as $m): ?>
                    <option value="<?= $m['id'] ?>"><?= htmlspecialchars(trim($m['nom'] . ' ' . $m['prenoms']) . ' (' . $m['telephone'] . ')') ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Produits disponibles à commandeer</label>
            <?php foreach ($produits as $l): ?>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="produits[]" value="<?= $l['id'] ?>" id="l<?= $l['id'] ?>" <?= $l['disponible'] <= 0 ? 'disabled' : '' ?>>
                    <label class="form-check-label" for="l<?= $l['id'] ?>">
                        <?= htmlspecialchars($l['titre']) ?> (Dispo : <?= (int) $l['disponible'] ?>)
                    </label>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Valider l'commande</button>
            <a href="<?= BASE_URL ?>/commandes" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>