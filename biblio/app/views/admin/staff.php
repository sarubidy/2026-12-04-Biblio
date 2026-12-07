<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin — Gérants & Bibliothécaires</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <h2 class="mb-3">Gestion des Gérants, Bibliothécaires & Rôles utilisateurs</h2>
    <?php if (!empty($flash)): ?><div class="alert alert-success"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/admin/staff" class="card p-3 mb-4">
        <h5>Créer un compte (Gérant / Bibliothécaire / Admin)</h5>
        <div class="row g-2">
            <div class="col-md-2"><input type="text" name="nom" class="form-control" placeholder="Nom" required></div>
            <div class="col-md-2"><input type="text" name="prenoms" class="form-control" placeholder="Prénoms" required></div>
            <div class="col-md-2"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
            <div class="col-md-2"><input type="text" name="telephone" class="form-control" placeholder="Téléphone" required></div>
            <div class="col-md-2"><input type="password" name="password" class="form-control" placeholder="Mot de passe" required></div>
            <div class="col-md-2 d-flex gap-1">
                <select name="role_id" class="form-select">
                    <?php foreach ($roles as $r): ?>
                        <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-success">+</button>
            </div>
        </div>
    </form>

    <table class="table table-striped bg-white align-middle">
        <thead class="table-dark"><tr><th>ID</th><th>Nom</th><th>Email</th><th>Téléphone</th><th>Rôle actuel</th><th>Changer rôle</th></tr></thead>
        <tbody>
            <?php foreach ($utilisateurs as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><?= htmlspecialchars(trim($u['nom'] . ' ' . $u['prenoms'])) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= htmlspecialchars($u['telephone']) ?></td>
                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($u['role_nom']) ?></span></td>
                    <td>
                        <form method="POST" action="<?= BASE_URL ?>/admin/staff/<?= $u['id'] ?>/role" class="d-flex gap-1">
                            <select name="role_id" class="form-select form-select-sm">
                                <?php foreach ($roles as $r): ?>
                                    <option value="<?= $r['id'] ?>" <?= (int)$u['role_id'] === (int)$r['id'] ? 'selected' : '' ?>><?= htmlspecialchars($r['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">OK</button>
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