<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Marques / Fournisseurs</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <h2 class="mb-3">Marques / Fournisseurs</h2>
    <table class="table table-striped bg-white">
        <thead><tr><th>Nom</th><th>Informations</th><th>Produits</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($auteurs as $a): ?>
                <tr>
                    <td><?= htmlspecialchars(trim($a['nom'] . ' ' . $a['prenoms'])) ?></td>
                    <td><?= htmlspecialchars($a['date_naissance'] ?? '—') ?></td>
                    <td><?= (int) $a['nb_livres'] ?></td>
                    <td><a href="<?= BASE_URL ?>/produits?auteur=<?= (int) $a['id'] ?>" class="btn btn-sm btn-outline-primary">Voir les produits</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>