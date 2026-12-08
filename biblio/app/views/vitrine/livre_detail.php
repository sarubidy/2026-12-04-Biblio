<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($livre['titre']) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <a href="<?= BASE_URL ?>/livres" class="btn btn-sm btn-outline-secondary mb-3">← Retour aux livres</a>

    <div class="card mb-4">
        <div class="card-body">
            <h2><?= htmlspecialchars($livre['titre']) ?></h2>
            <p class="mb-1"><strong>Auteur :</strong> <?= htmlspecialchars(trim($livre['auteur_nom'] . ' ' . $livre['auteur_prenoms'])) ?></p>
            <p class="mb-1"><strong>Catégorie :</strong> <?= htmlspecialchars($livre['categorie']) ?></p>
            <p class="mb-0"><strong>Disponibles :</strong> <span class="badge <?= $livre['disponible'] > 0 ? 'bg-success' : 'bg-danger' ?>"><?= (int) $livre['disponible'] ?></span></p>
        </div>
    </div>

    <h4>Historique des emprunts</h4>
    <?php if (empty($livre['emprunts'])): ?>
        <p class="text-muted">Aucun emprunt enregistré pour ce livre.</p>
    <?php else: ?>
        <table class="table table-bordered bg-white">
            <thead><tr><th>Membre</th><th>Date emprunt</th><th>Date retour</th><th>Statut</th></tr></thead>
            <tbody>
                <?php foreach ($livre['emprunts'] as $e): ?>
                    <tr>
                        <td><?= htmlspecialchars(trim($e['membre_nom'] . ' ' . $e['membre_prenoms'])) ?></td>
                        <td><?= htmlspecialchars($e['date_emprunt']) ?></td>
                        <td><?= htmlspecialchars($e['date_retour'] ?? '—') ?></td>
                        <td><?= $e['date_retour'] ? '<span class="badge bg-success">Rendu</span>' : '<span class="badge bg-warning text-dark">En cours</span>' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>