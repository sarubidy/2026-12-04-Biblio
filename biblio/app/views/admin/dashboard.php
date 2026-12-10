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
    <h2 class="mb-4">Dashboard Administrateur</h2>

    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="card p-3 border-primary"><h5>Produits</h5><h2><?= $metrics['total_produits'] ?></h2></div></div>
        <div class="col-md-3"><div class="card p-3 border-success"><h5>Exemplaires dispos</h5><h2><?= $metrics['exemplaires_dispo'] ?></h2></div></div>
        <div class="col-md-3"><div class="card p-3 border-warning"><h5>Emprunts en cours</h5><h2><?= $metrics['emprunts_en_cours'] ?></h2></div></div>
        <div class="col-md-3"><div class="card p-3 border-info"><h5>Utilisateurs</h5><h2><?= $metrics['total_membres'] ?></h2></div></div>
    </div>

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