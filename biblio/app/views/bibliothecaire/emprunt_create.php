<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle commande / sortie</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <nav aria-label="Fil d'Ariane" class="mb-2">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Accueil</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/commandes">Commandes</a></li>
            <li class="breadcrumb-item active" aria-current="page">Nouvelle commande</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
        <h2 class="mb-0">Nouvelle commande</h2>
        <a href="<?= BASE_URL ?>/commandes" class="btn btn-outline-secondary">Retour</a>
    </div>

    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/commandes" class="card p-4">
        <?php if (!empty($isManager)): ?>
            <div class="mb-3">
                <label class="form-label fw-bold">Client / Membre</label>
                <select name="id_membre" class="form-select" required>
                    <option value="">-- Choisir un membre --</option>
                    <?php foreach (($membres ?? []) as $m): ?>
                        <option value="<?= (int)$m['id'] ?>"><?= htmlspecialchars(trim(($m['nom'] ?? '') . ' ' . ($m['prenoms'] ?? '')) . ' (' . ($m['telephone'] ?? '') . ')') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php else: ?>
            <div class="alert alert-info">La commande sera créée pour votre compte (<?= htmlspecialchars(trim(($user['nom'] ?? '') . ' ' . ($user['prenoms'] ?? ''))) ?>).</div>
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label fw-bold">Produits (prix unitaire copié dans la ligne)</label>
            <div class="border rounded p-3 bg-white" style="max-height: 360px; overflow:auto;">
                <?php foreach (($livres ?? []) as $l): ?>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="produits[]" value="<?= (int)$l['id'] ?>" id="p<?= (int)$l['id'] ?>" <?= ((int)($l['disponible'] ?? 0) <= 0) ? 'disabled' : '' ?>>
                        <label class="form-check-label" for="p<?= (int)$l['id'] ?>">
                            <?= htmlspecialchars($l['titre'] ?? '') ?>
                            <span class="text-muted">(Prix: <?= number_format((float)($l['prix'] ?? 0), 2, ',', ' ') ?> Ar | Stock: <?= (int)($l['disponible'] ?? 0) ?>)</span>
                        </label>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($livres)): ?>
                    <div class="text-muted">Aucun produit disponible.</div>
                <?php endif; ?>
            </div>
            <small class="text-muted">Cochez un ou plusieurs produits. Le total sera calculé automatiquement.</small>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Créer la commande (brouillon)</button>
            <a href="<?= BASE_URL ?>/commandes" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
