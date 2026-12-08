<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gérant — Liste des membres</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <h2 class="mb-3">Liste des membres inscrits</h2>
    <table class="table table-striped bg-white">
        <thead class="table-dark"><tr><th>ID</th><th>Nom & Prénoms</th><th>Email</th><th>Téléphone</th><th>Rôle</th></tr></thead>
        <tbody>
            <?php foreach ($membres as $m): ?>
                <tr>
                    <td><?= $m['id'] ?></td>
                    <td><?= htmlspecialchars(trim($m['nom'] . ' ' . $m['prenoms'])) ?></td>
                    <td><?= htmlspecialchars($m['email']) ?></td>
                    <td><?= htmlspecialchars($m['telephone']) ?></td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars($m['role_nom']) ?></span></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>