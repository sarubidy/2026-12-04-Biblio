<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bibliothécaire — Commandes & Retour / Clôtures</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Gestion des commandes / mouvements & retours</h2>
        <a href="<?= BASE_URL ?>/commandes/create" class="btn btn-success">+ Nouvelle commande / sortie</a>
    </div>

    <?php if (!empty($flash)): ?><div class="alert alert-success"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <?php foreach ($commandes as $emp): ?>
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <strong>Commande #<?= $emp['id'] ?> — <?= htmlspecialchars($emp['membre']) ?> (<?= htmlspecialchars($emp['telephone']) ?>)</strong>
                <span>Date : <?= htmlspecialchars($emp['date_commande']) ?></span>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($emp['lignes'] as $ligne): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><?= htmlspecialchars($ligne['titre']) ?></span>
                        <?php if ($ligne['date_retour']): ?>
                            <span class="badge bg-success">Clôturé le <?= htmlspecialchars($ligne['date_retour']) ?></span>
                        <?php else: ?>
                            <form method="POST" action="<?= BASE_URL ?>/commandes/retour/<?= $ligne['fille_id'] ?>" class="m-0">
                                <button type="submit" class="btn btn-sm btn-warning">Valider le retour</button>
                            </form>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>