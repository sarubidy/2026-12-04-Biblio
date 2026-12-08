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
    <a href="<?= BASE_URL ?>/produits" class="btn btn-sm btn-outline-secondary mb-3">← Retour aux produits</a>

    <div class="card mb-4">
        <div class="card-body">
            <h2><?= htmlspecialchars($livre['titre']) ?></h2>
            <p class="mb-1"><strong>Marque / Fournisseur :</strong> <?= htmlspecialchars(trim($livre['auteur_nom'] . ' ' . $livre['auteur_prenoms'])) ?></p>
            <p class="mb-1"><strong>Catégorie :</strong> <?= htmlspecialchars($livre['categorie']) ?></p>
            <p class="mb-1"><strong>Prix :</strong> <?= number_format((float)($livre['prix'] ?? 0), 2, ',', ' ') ?> Ar</p>
            <p class="mb-0"><strong>Stock disponible :</strong> <span class="badge <?= $livre['disponible'] > 0 ? 'bg-success' : 'bg-danger' ?>"><?= (int) $livre['disponible'] ?></span></p>
        </div>
    </div>

    <h4>Historique des mouvements / commandes</h4>
    <?php if (empty($livre['emprunts'])): ?>
        <p class="text-muted">Aucun mouvement enregistré pour ce produit.</p>
    <?php else: ?>
        <table class="table table-bordered bg-white">
            <thead><tr><th>Membre</th><th>Date sortie</th><th>Date retour</th><th>Statut</th></tr></thead>
            <tbody>
                <?php foreach ($livre['emprunts'] as $e): ?>
                    <tr>
                        <td><?= htmlspecialchars(trim($e['membre_nom'] . ' ' . $e['membre_prenoms'])) ?></td>
                        <td><?= htmlspecialchars($e['date_emprunt']) ?></td>
                        <td><?= htmlspecialchars($e['date_retour'] ?? '—') ?></td>
                        <td><?= $e['date_retour'] ? '<span class="badge bg-success">Retourné / Clôturé</span>' : '<span class="badge bg-warning text-dark">En cours</span>' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>