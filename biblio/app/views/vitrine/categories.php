<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catégories</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <h2 class="mb-3">Catégories de produits</h2>
    <div class="row g-3">
        <?php foreach ($categories as $c): ?>
            <div class="col-md-4">
                <div class="card p-3 d-flex flex-row justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0"><?= htmlspecialchars($c['libelle']) ?></h5>
                        <small class="text-muted"><?= (int) $c['nb_livres'] ?> produit(s)</small>
                    </div>
                    <a href="<?= BASE_URL ?>/produits?categorie=<?= (int) $c['id'] ?>" class="btn btn-sm btn-outline-primary">Voir</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>