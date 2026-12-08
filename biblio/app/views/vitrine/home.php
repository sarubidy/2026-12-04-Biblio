<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil — Bibliothèque</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <div class="p-4 mb-4 bg-white rounded shadow-sm">
        <h1>Bienvenue à la Bibliothèque</h1>
        <p class="text-muted">Consultez notre catalogue, les auteurs et la disponibilité des ouvrages en temps réel.</p>
        <a href="<?= BASE_URL ?>/livres" class="btn btn-primary">Explorer le catalogue</a>
    </div>

    <div class="row g-3 mb-4 text-center">
        <div class="col-md-3"><div class="card p-3"><h3><?= $stats['livres'] ?></h3><small>Titres</small></div></div>
        <div class="col-md-3"><div class="card p-3"><h3><?= $stats['disponibles'] ?></h3><small>Exemplaires dispos</small></div></div>
        <div class="col-md-3"><div class="card p-3"><h3><?= $stats['auteurs'] ?></h3><small>Auteurs</small></div></div>
        <div class="col-md-3"><div class="card p-3"><h3><?= $stats['categories'] ?></h3><small>Catégories</small></div></div>
    </div>

    <h3 class="mb-3">Derniers livres ajoutés</h3>
    <div class="row g-3">
        <?php foreach ($recents as $l): ?>
            <div class="col-md-3">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="badge bg-secondary mb-2"><?= htmlspecialchars($l['categorie']) ?></span>
                        <h5 class="card-title"><?= htmlspecialchars($l['titre']) ?></h5>
                        <p class="card-text text-muted"><?= htmlspecialchars(trim($l['auteur_nom'] . ' ' . $l['auteur_prenoms'])) ?></p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <span class="badge <?= $l['disponible'] > 0 ? 'bg-success' : 'bg-danger' ?>"><?= (int) $l['disponible'] ?> dispo</span>
                        <a href="<?= BASE_URL ?>/livres/<?= (int) $l['id'] ?>" class="btn btn-sm btn-outline-primary">Détail</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>