<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin — Dashboard</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <h2 class="mb-4"><?= tr('dashboard.title') ?></h2>
    <?php if (!empty($flash)): ?><div class="alert alert-success"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="card p-3 border-primary"><h5><?= tr('dashboard.products') ?></h5><h2><?= $metrics['total_livres'] ?></h2></div></div>
        <div class="col-md-3"><div class="card p-3 border-success"><h5><?= tr('dashboard.stock') ?></h5><h2><?= $metrics['exemplaires_dispo'] ?></h2></div></div>
        <div class="col-md-3"><div class="card p-3 border-warning"><h5><?= tr('dashboard.open_orders') ?></h5><h2><?= $metrics['emprunts_en_cours'] ?></h2></div></div>
        <div class="col-md-3"><div class="card p-3 border-info"><h5><?= tr('dashboard.users') ?></h5><h2><?= $metrics['total_membres'] ?></h2></div></div>
    </div>

    <section class="card p-3 mb-4" aria-labelledby="titre-commandes-retard">
        <h4 id="titre-commandes-retard" class="mb-3"><a href="<?= BASE_URL ?>/commandes?statut=en_retard" class="text-decoration-none">⏰ <?= tr('dashboard.overdue') ?> — <?= tr('dashboard.see_list') ?></a></h4>
        <p><?= tr('dashboard.loan_rule') ?></p>
        <?php if (empty($commandesEnRetard)): ?>
            <div class="alert alert-success mb-0" role="status"><span aria-hidden="true">✓ </span><?= tr('dashboard.no_overdue') ?></div>
        <?php else: ?>
            <div class="alert alert-warning" role="alert"><span aria-hidden="true">⚠ </span><strong><?= count($commandesEnRetard) ?> <?= tr(count($commandesEnRetard) === 1 ? 'dashboard.overdue_one' : 'dashboard.overdue_items') ?></strong></div>
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle mb-0">
                    <thead class="table-light"><tr><th>Commande</th><th>Client</th><th>Produit</th><th>Date d'échéance</th><th>Statut</th></tr></thead>
                    <tbody>
                    <?php foreach ($commandesEnRetard as $commande): ?>
                        <tr>
                            <td><a href="<?= BASE_URL ?>/commandes/<?= (int) $commande['commande_id'] ?>">#<?= (int) $commande['commande_id'] ?></a></td>
                            <td><?= htmlspecialchars(trim($commande['membre_nom'] . ' ' . ($commande['membre_prenoms'] ?? ''))) ?></td>
                            <td><?= htmlspecialchars($commande['produit_nom']) ?></td>
                            <td><?= htmlspecialchars($commande['date_echeance']) ?></td>
                            <td><span class="badge bg-danger"><span aria-hidden="true">⏰ </span>En retard</span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <h4 class="mb-3">Valeur du stock et gains potentiels</h4>
    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card p-3 border-secondary"><h6>Valeur d'achat du stock disponible</h6><h3><?= number_format($metrics['valeur_stock'], 2, ',', ' ') ?> Ar</h3></div></div>
        <div class="col-md-4"><div class="card p-3 border-primary"><h6>Valeur de vente du stock disponible</h6><h3><?= number_format($metrics['valeur_vente_stock'], 2, ',', ' ') ?> Ar</h3></div></div>
        <div class="col-md-4"><div class="card p-3 border-success"><h6>Marge potentielle du stock disponible</h6><h3><?= number_format($metrics['marge_potentielle'], 2, ',', ' ') ?> Ar</h3></div></div>
    </div>
    <p class="text-muted small">La marge potentielle correspond à (prix de vente − prix d'achat) × stock disponible. Elle ne représente pas des gains encaissés : les commandes actuelles sont des emprunts/sorties de stock.</p>

    <section class="card p-3 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
            <div>
                <h4 class="mb-1"><a href="<?= BASE_URL ?>/gerant/produits?stock_max=<?= (int) $seuilStockBas ?>" class="text-decoration-none"><?= tr('dashboard.low_stock') ?> — <?= tr('dashboard.see_list') ?></a></h4>
                <p class="text-muted mb-0">Alerte quand le stock disponible est inférieur ou égal au seuil.</p>
            </div>
            <form method="POST" action="<?= BASE_URL ?>/admin/dashboard/seuil-stock-bas" class="d-flex gap-2 align-items-end">
                <div>
                    <label for="seuil_stock_bas" class="form-label">Seuil (unités)</label>
                    <input id="seuil_stock_bas" name="seuil_stock_bas" type="number" class="form-control" min="1" max="100000" step="1" value="<?= (int) $seuilStockBas ?>" required>
                </div>
                <button type="submit" class="btn btn-primary"><?= tr('dashboard.save') ?></button>
            </form>
        </div>
        <?php if (!$produitsStockBas): ?>
            <div class="alert alert-success mb-0"><?= tr('dashboard.low_stock_none') ?></div>
        <?php else: ?>
            <div class="alert alert-warning mb-3" role="alert">
                <strong><?= count($produitsStockBas) ?> produit<?= count($produitsStockBas) > 1 ? 's' : '' ?> à surveiller</strong>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle mb-0">
                    <thead class="table-light"><tr><th>Produit</th><th>Marque</th><th>Catégorie</th><th>Stock disponible</th></tr></thead>
                    <tbody>
                    <?php foreach ($produitsStockBas as $produit): ?>
                        <tr>
                            <td><?= htmlspecialchars($produit['nom']) ?></td>
                            <td><?= htmlspecialchars($produit['marque']) ?></td>
                            <td><?= htmlspecialchars($produit['categorie']) ?></td>
                            <td><span class="badge bg-danger"><?= (int) $produit['disponible'] ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <div class="card p-3">
        <h5>Répartition des utilisateurs par rôle</h5>
        <table class="table mb-0">
            <thead><tr><th>Rôle</th><th>Nombre de comptes</th></tr></thead>
            <tbody>
                <?php foreach ($metrics['par_role'] as $r): ?>
                    <tr>
                        <td><span class="badge bg-dark"><?= htmlspecialchars($r['nom']) ?></span></td>
                        <td><?= (int) $r['total'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
