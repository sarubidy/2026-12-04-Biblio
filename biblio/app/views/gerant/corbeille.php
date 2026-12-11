<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Corbeille — Produits</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<main class="container pb-5">
    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
        <h2 class="mb-0">Corbeille des produits</h2>
        <a class="btn btn-outline-primary" href="<?= BASE_URL ?>/gerant/produits">Retour aux produits</a>
    </div>
    <?php if (!empty($flash)): ?><div class="alert alert-success"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <?php if (!$produits): ?>
        <div class="alert alert-info">La corbeille est vide.</div>
    <?php else: ?>
        <div class="table-responsive bg-white">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr><th>Produit</th><th>Marque</th><th>Catégorie</th><th>Stock</th><th>Supprimé le</th><th>Action</th></tr>
                </thead>
                <tbody>
                <?php foreach ($produits as $produit): ?>
                    <tr>
                        <td><?= htmlspecialchars($produit['nom']) ?></td>
                        <td><?= htmlspecialchars($produit['marque']) ?></td>
                        <td><?= htmlspecialchars($produit['categorie']) ?></td>
                        <td><?= (int) $produit['disponible'] ?></td>
                        <td><?= htmlspecialchars($produit['deleted_at']) ?></td>
                        <td class="d-flex gap-2">
                            <form method="POST" action="<?= BASE_URL ?>/gerant/produits/<?= (int) $produit['id'] ?>/restaurer">
                                <button type="submit" class="btn btn-sm btn-success">Restaurer</button>
                            </form>
                            <?php if (($user['role'] ?? '') === 'administrateur'): ?>
                                <form method="POST" action="<?= BASE_URL ?>/gerant/produits/<?= (int) $produit['id'] ?>/supprimer-definitivement" onsubmit="return confirm('Suppression définitive : le produit et son historique de mouvements seront supprimés. Continuer ?');">
                                    <button type="submit" class="btn btn-sm btn-danger">Supprimer définitivement</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
