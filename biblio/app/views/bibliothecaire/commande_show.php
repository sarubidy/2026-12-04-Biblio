<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail commande</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
        <div>
            <h2 class="mb-1">Commande #<?= (int)$commande['id'] ?></h2>
            <p class="text-muted mb-0">Détail de la commande et de ses lignes.</p>
        </div>
        <a href="<?= BASE_URL ?>/commandes" class="btn btn-outline-secondary">← Retour aux commandes</a>
    </div>

    <?php if (!empty($flash)): ?><div class="alert alert-success"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4"><strong>Client / Membre :</strong><br><?= htmlspecialchars($commande['membre'] ?? '') ?></div>
                <div class="col-md-4"><strong>Email :</strong><br><?= htmlspecialchars($commande['email'] ?? '') ?></div>
                <div class="col-md-4"><strong>Téléphone :</strong><br><?= htmlspecialchars($commande['telephone'] ?? '') ?></div>
                <div class="col-md-4"><strong>Date :</strong><br><?= htmlspecialchars($commande['date_emprunt'] ?? '') ?></div>
                <div class="col-md-4"><strong>Nombre de produits :</strong><br><?= (int)($commande['nombre_livre'] ?? 0) ?></div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><strong>Lignes de commande</strong></div>
        <div class="table-responsive">
            <table class="table table-bordered mb-0 align-middle bg-white">
                <thead class="table-light">
                    <tr>
                        <th>#Ligne</th>
                        <th>Produit</th>
                        <th>Statut</th>
                        <th>Date retour/clôture</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (($commande['lignes'] ?? []) as $ligne): ?>
                        <tr>
                            <td><?= (int)$ligne['fille_id'] ?></td>
                            <td><?= htmlspecialchars($ligne['titre'] ?? '') ?></td>
                            <td>
                                <?php if (!empty($ligne['date_retour'])): ?>
                                    <span class="badge bg-success">Clôturé</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">En cours</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($ligne['date_retour'] ?? '—') ?></td>
                            <td>
                                <?php if (empty($ligne['date_retour'])): ?>
                                    <form method="POST" action="<?= BASE_URL ?>/commandes/retour/<?= (int)$ligne['fille_id'] ?>" class="m-0">
                                        <button type="submit" class="btn btn-sm btn-warning">Valider le retour / clôture</button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($commande['lignes'])): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Aucune ligne.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
