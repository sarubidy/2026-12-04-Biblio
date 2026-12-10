<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commandes</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
        <div>
            <h2 class="mb-1">Commandes</h2>
            <p class="text-muted mb-0"><?= !empty($isManager) ? 'Toutes les commandes.' : 'Mes commandes.' ?></p>
        </div>
        <a href="<?= BASE_URL ?>/commandes/create" class="btn btn-success">+ Nouvelle commande</a>
    </div>

    <?php if (!empty($flash)): ?><div class="alert alert-success"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <?php foreach (($emprunts ?? []) as $emp): ?>
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center gap-2 flex-wrap">
                <div>
                    <strong>Commande #<?= (int)$emp['id'] ?></strong>
                    <span class="text-muted ms-2"><?= htmlspecialchars($emp['membre'] ?? '') ?></span>
                    <span class="text-muted ms-2">Date : <?= htmlspecialchars($emp['date_emprunt'] ?? '') ?></span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <?php
                        $st = $emp['statut'] ?? 'draft';
                        $badge = ['draft'=>'secondary','validated'=>'primary','delivered'=>'success','cancelled'=>'danger'][$st] ?? 'secondary';
                    ?>
                    <span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($st) ?></span>
                    <span class="fw-semibold"><?= number_format((float)($emp['total'] ?? 0), 2, ',', ' ') ?> Ar</span>
                    <a class="btn btn-sm btn-outline-primary" href="<?= BASE_URL ?>/commandes/<?= (int)$emp['id'] ?>">Voir détail</a>
                </div>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach (($emp['lignes'] ?? []) as $ligne): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center gap-2 flex-wrap">
                        <span>
                            <?= htmlspecialchars($ligne['titre'] ?? '') ?>
                            <small class="text-muted">(PU: <?= number_format((float)($ligne['unit_price'] ?? 0), 2, ',', ' ') ?> Ar × <?= (int)($ligne['quantite'] ?? 1) ?>)</small>
                        </span>
                        <?php if (!empty($ligne['date_retour'])): ?>
                            <span class="badge bg-success">Clôturé</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">En cours</span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
                <?php if (empty($emp['lignes'])): ?>
                    <li class="list-group-item text-muted">Aucune ligne.</li>
                <?php endif; ?>
            </ul>
        </div>
    <?php endforeach; ?>
    <?php if (empty($emprunts)): ?>
        <div class="alert alert-info">Aucune commande.</div>
    <?php endif; ?>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
