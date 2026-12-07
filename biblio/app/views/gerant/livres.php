<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gérant — CRUD Livres</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <h2 class="mb-3">Gestion des livres (Gérant)</h2>
    <?php if (!empty($flash)): ?><div class="alert alert-success"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/gerant/livres" class="card p-3 mb-4">
        <h5>Ajouter un livre</h5>
        <div class="row g-2">
            <div class="col-md-4"><input type="text" name="titre" class="form-control" placeholder="Titre du livre" required></div>
            <div class="col-md-3">
                <select name="id_auteur" class="form-select" required>
                    <?php foreach ($auteurs as $a): ?>
                        <option value="<?= $a['id'] ?>"><?= htmlspecialchars(trim($a['nom'] . ' ' . $a['prenoms'])) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="id_categorie" class="form-select" required>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['libelle']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-1"><input type="number" name="stock" class="form-control" value="1" min="0"></div>
            <div class="col-md-2"><button class="btn btn-success w-100" type="submit">Ajouter</button></div>
        </div>
    </form>

    <table class="table table-bordered bg-white align-middle">
        <thead class="table-dark"><tr><th>ID</th><th>Titre</th><th>Auteur</th><th>Catégorie</th><th>Stock dispo</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($livres as $l): ?>
                <tr>
                    <form method="POST" action="<?= BASE_URL ?>/gerant/livres/<?= $l['id'] ?>/update">
                        <td><?= $l['id'] ?></td>
                        <td><input type="text" name="titre" value="<?= htmlspecialchars($l['titre']) ?>" class="form-control form-control-sm"></td>
                        <td>
                            <select name="id_auteur" class="form-select form-select-sm">
                                <?php foreach ($auteurs as $a): ?>
                                    <option value="<?= $a['id'] ?>" <?= (int)$l['id_auteur'] === (int)$a['id'] ? 'selected' : '' ?>><?= htmlspecialchars($a['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <select name="id_categorie" class="form-select form-select-sm">
                                <?php foreach ($categories as $c): ?>
                                    <option value="<?= $c['id'] ?>" <?= (int)$l['id_categorie'] === (int)$c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['libelle']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td style="width:95px"><input type="number" name="stock" value="<?= (int) $l['disponible'] ?>" min="0" class="form-control form-control-sm"></td>
                        <td class="d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-primary">Enregistrer</button>
                    </form>
                            <form method="POST" action="<?= BASE_URL ?>/gerant/livres/<?= $l['id'] ?>/delete" onsubmit="return confirm('Supprimer ce livre ?');">
                                <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                            </form>
                        </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>