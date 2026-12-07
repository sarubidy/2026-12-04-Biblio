<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin — CRUD Rôles</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <h2 class="mb-3">Gestion des rôles</h2>
    <?php if (!empty($flash)): ?><div class="alert alert-success"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/admin/roles" class="row g-2 mb-4">
        <div class="col-md-4"><input type="text" name="nom" class="form-control" placeholder="Nom du rôle (ex: superviseur)" required></div>
        <div class="col-md-2"><button type="submit" class="btn btn-success">Créer le rôle</button></div>
    </form>

    <table class="table table-bordered bg-white w-75">
        <thead class="table-dark"><tr><th>ID</th><th>Nom du rôle</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($roles as $r): ?>
                <tr>
                    <form method="POST" action="<?= BASE_URL ?>/admin/roles/<?= $r['id'] ?>/update">
                        <td><?= $r['id'] ?></td>
                        <td><input type="text" name="nom" value="<?= htmlspecialchars($r['nom']) ?>" class="form-control form-control-sm"></td>
                        <td class="d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-primary">Modifier</button>
                    </form>
                            <form method="POST" action="<?= BASE_URL ?>/admin/roles/<?= $r['id'] ?>/delete" onsubmit="return confirm('Supprimer ce rôle ?');">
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