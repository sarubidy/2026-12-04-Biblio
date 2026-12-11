<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gérant — Catégories</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
        <div>
            <h2 class="mb-1">Gestion des catégories</h2>
            <p class="text-muted mb-0">Créez, modifiez ou supprimez les catégories de produits/livres.</p>
        </div>
        <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/gerant/produits">← Retour aux livres</a>
    </div>

    <?php if (!empty($flash)): ?><div class="alert alert-success"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/gerant/categories" class="card p-3 mb-4">
        <h5 class="mb-3">Ajouter une catégorie</h5>
        <div class="row g-2">
            <div class="col-md-9">
                <input type="text" name="libelle" class="form-control" placeholder="Libellé de la catégorie (ex: Informatique)" required>
            </div>
            <div class="col-md-3">
                <button class="btn btn-success w-100" type="submit">Ajouter</button>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered bg-white align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th>Libellé</th>
                            <th style="width: 160px;">Nombre de livres</th>
                            <th style="width: 220px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (($categories ?? []) as $c): ?>
                            <tr>
                                <td><?= (int)$c['id'] ?></td>
                                <td>
                                    <form method="POST" action="<?= BASE_URL ?>/gerant/categories/<?= (int)$c['id'] ?>/update" class="d-flex gap-2">
                                        <input type="text" name="libelle" value="<?= htmlspecialchars((string)$c['libelle']) ?>" class="form-control form-control-sm" required>
                                        <button type="submit" class="btn btn-sm btn-primary">Enregistrer</button>
                                    </form>
                                </td>
                                <td>
                                    <span class="badge text-bg-secondary"><?= (int)($c['nb_livres'] ?? 0) ?></span>
                                </td>
                                <td>
                                    <form method="POST" action="<?= BASE_URL ?>/gerant/categories/<?= (int)$c['id'] ?>/delete" onsubmit="return confirm('Supprimer cette catégorie ?');" class="m-0">
                                        <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                    </form>
                                    <?php if (($user['role'] ?? '') === 'administrateur'): ?>
                                        <form method="POST" action="<?= BASE_URL ?>/gerant/categories/<?= (int)$c['id'] ?>/purge" onsubmit="return confirm('Supprimer DÉFINITIVEMENT cette catégorie ? Cette action est irréversible.');" class="m-0 mt-1">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Suppression définitive (administrateur)">Purger</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($categories)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Aucune catégorie.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
