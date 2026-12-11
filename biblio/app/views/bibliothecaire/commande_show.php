<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail commande</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <nav aria-label="Fil d'Ariane" class="mb-2">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Accueil</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/commandes">Commandes</a></li>
            <li class="breadcrumb-item active" aria-current="page">Commande #<?= (int)$commande['id'] ?></li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
        <div>
            <h2 class="mb-1">Commande #<?= (int)$commande['id'] ?></h2>
            <p class="text-muted mb-0">Détail de la commande et de ses lignes.</p>
        </div>
        <a href="<?= BASE_URL ?>/commandes" class="btn btn-outline-secondary">← Retour aux commandes</a>
    </div>

    <?php if (!empty($flash)): ?><div class="alert alert-success"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <?php $st = $commande['statut'] ?? 'draft'; $badge = ['draft'=>'secondary','validated'=>'primary','delivered'=>'success','cancelled'=>'danger'][$st] ?? 'secondary'; ?>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3"><strong>Client / Membre :</strong><br><?= htmlspecialchars($commande['membre'] ?? '') ?></div>
                <div class="col-md-3"><strong>Email :</strong><br><?= htmlspecialchars($commande['email'] ?? '') ?></div>
                <div class="col-md-2"><strong>Téléphone :</strong><br><?= htmlspecialchars($commande['telephone'] ?? '') ?></div>
                <div class="col-md-2"><strong>Date :</strong><br><?= htmlspecialchars($commande['date_emprunt'] ?? '') ?></div>
                <div class="col-md-2"><strong>Statut :</strong><br><span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($st) ?></span></div>
                <div class="col-md-3"><strong>Total :</strong><br><span class="fs-5 fw-semibold"><?= number_format((float)($commande['total'] ?? 0), 2, ',', ' ') ?> Ar</span></div>
            </div>

            <hr>
            <div class="d-flex gap-2 flex-wrap">
                <?php if ($st === 'draft'): ?>
                    <form method="POST" action="<?= BASE_URL ?>/commandes/<?= (int)$commande['id'] ?>/status" class="m-0">
                        <input type="hidden" name="statut" value="validated">
                        <button class="btn btn-primary btn-sm" type="submit">Valider</button>
                    </form>
                <?php endif; ?>
                <?php if ($st === 'validated'): ?>
                    <form method="POST" action="<?= BASE_URL ?>/commandes/<?= (int)$commande['id'] ?>/status" class="m-0">
                        <input type="hidden" name="statut" value="delivered">
                        <button class="btn btn-success btn-sm" type="submit">Marquer livrée</button>
                    </form>
                <?php endif; ?>
                <?php if (!empty($isManager) && in_array($st, ['draft','validated'], true)): ?>
                    <form method="POST" action="<?= BASE_URL ?>/commandes/<?= (int)$commande['id'] ?>/status" class="m-0" onsubmit="return confirm('Annuler cette commande ?');">
                        <input type="hidden" name="statut" value="cancelled">
                        <button class="btn btn-outline-danger btn-sm" type="submit">Annuler (gestionnaire)</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center gap-2 flex-wrap">
            <strong>Lignes de commande</strong>
            <span class="text-muted small">Le total est recalculé à chaque modification des lignes.</span>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered mb-0 align-middle bg-white">
                <thead class="table-light">
                    <tr>
                        <th>#Ligne</th>
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Qté</th>
                        <th>Sous-total</th>
                        <th>Statut ligne</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (($commande['lignes'] ?? []) as $ligne): ?>
                        <tr>
                            <td><?= (int)$ligne['fille_id'] ?></td>
                            <td><?= htmlspecialchars($ligne['titre'] ?? '') ?></td>
                            <td><?= number_format((float)($ligne['unit_price'] ?? 0), 2, ',', ' ') ?> Ar</td>
                            <td><?= (int)($ligne['quantite'] ?? 1) ?></td>
                            <td><?= number_format((float)($ligne['unit_price'] ?? 0) * (int)($ligne['quantite'] ?? 1), 2, ',', ' ') ?> Ar</td>
                            <td>
                                <?php if (!empty($ligne['date_retour'])): ?>
                                    <span class="badge bg-success">Clôturé</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">En cours</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <?php if (empty($ligne['date_retour']) && $st !== 'cancelled'): ?>
                                        <form method="POST" action="<?= BASE_URL ?>/commandes/retour/<?= (int)$ligne['fille_id'] ?>" class="m-0">
                                            <button type="submit" class="btn btn-sm btn-outline-warning">Clôturer ligne</button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($st === 'draft'): ?>
                                        <form method="POST" action="<?= BASE_URL ?>/commandes/lines/<?= (int)$ligne['fille_id'] ?>/delete" class="m-0" onsubmit="return confirm('Supprimer cette ligne ?');">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if (!empty($ligne['date_retour']) && $st !== 'draft'): ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($commande['lignes'])): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">Aucune ligne.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($st === 'draft'): ?>
    <div class="card">
        <div class="card-header"><strong>Ajouter une ligne</strong></div>
        <div class="card-body">
            <form method="POST" action="<?= BASE_URL ?>/commandes/<?= (int)$commande['id'] ?>/lines" class="row g-2 align-items-end">
                <div class="col-md-8">
                    <label class="form-label">Produit</label>
                    <select name="id_produit" class="form-select" required>
                        <option value="">-- Choisir un produit --</option>
                        <?php foreach (($produits ?? []) as $p): ?>
                            <option value="<?= (int)$p['id'] ?>" <?= ((int)($p['disponible'] ?? 0) <= 0) ? 'disabled' : '' ?>>
                                <?= htmlspecialchars($p['titre'] ?? '') ?> (Prix: <?= number_format((float)($p['prix'] ?? 0), 2, ',', ' ') ?> Ar | Stock: <?= (int)($p['disponible'] ?? 0) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-success w-100">Ajouter la ligne</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
