<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commandes</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
        <div>
            <h2 class="mb-1">Commandes</h2>
            <p class="text-muted mb-0"><?= !empty($isManager) ? 'Toutes les commandes.' : 'Mes commandes.' ?></p>
        </div>
        <a href="<?= BASE_URL ?>/commandes/create" class="btn btn-success">+ Nouvelle commande</a>
    </div>

    <?php if (!empty($flash)): ?><div class="alert alert-success"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <?php
    $filters = $filters ?? ['statut' => '', 'du' => '', 'au' => '', 'categorie' => null];
    $filters += ['sort' => 'date', 'dir' => 'DESC'];
    $hasFilters = $filters['statut'] !== '' || $filters['du'] !== '' || $filters['au'] !== '' || $filters['categorie'];
    ?>
    <form method="GET" action="<?= BASE_URL ?>/commandes" class="row g-2 align-items-end mb-3">
        <input type="hidden" name="sort" value="<?= htmlspecialchars($filters['sort']) ?>">
        <input type="hidden" name="dir" value="<?= htmlspecialchars($filters['dir']) ?>">
        <div class="col-md-3">
            <label class="form-label small mb-1" for="f-statut">Statut</label>
            <select id="f-statut" name="statut" class="form-select">
                <option value="">Tous les statuts</option>
                <option value="en_cours" <?= $filters['statut'] === 'en_cours' ? 'selected' : '' ?>>En cours (retour attendu)</option>
                <option value="cloturee" <?= $filters['statut'] === 'cloturee' ? 'selected' : '' ?>>Clôturée</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small mb-1" for="f-cat">Catégorie</label>
            <select id="f-cat" name="categorie" class="form-select">
                <option value="">Toutes catégories</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int) $c['id'] ?>" <?= (int) $filters['categorie'] === (int) $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['libelle']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1" for="f-du">Du</label>
            <input id="f-du" type="date" name="du" class="form-control" value="<?= htmlspecialchars($filters['du']) ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1" for="f-au">Au</label>
            <input id="f-au" type="date" name="au" class="form-control" value="<?= htmlspecialchars($filters['au']) ?>">
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button class="btn btn-primary w-100" type="submit">Filtrer</button>
            <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/commandes">Reset</a>
        </div>
    </form>

    <?php
    // Barre de tri : un clic sur la colonne active inverse le sens ; filtres conservés, retour à la 1re valeur
    $colonnes = ['date' => 'Date', 'numero' => 'N°', 'client' => 'Client', 'nb_produits' => 'Nb produits', 'statut' => 'Statut'];
    ?>
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <span class="small text-muted">Trier par :</span>
        <?php foreach ($colonnes as $key => $label):
            $actif = $filters['sort'] === $key;
            $nextDir = $actif && $filters['dir'] === 'ASC' ? 'DESC' : 'ASC';
            $href = BASE_URL . '/commandes?' . http_build_query(array_merge($filters, ['sort' => $key, 'dir' => $nextDir]));
        ?>
            <a class="btn btn-sm <?= $actif ? 'btn-dark' : 'btn-outline-secondary' ?>" href="<?= $href ?>"
               <?= $actif ? 'aria-sort="' . ($filters['dir'] === 'ASC' ? 'ascending' : 'descending') . '"' : '' ?>>
                <?= $label ?><?= $actif ? ($filters['dir'] === 'ASC' ? ' ▲' : ' ▼') : '' ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($emprunts)): ?>
        <div class="alert alert-warning text-center py-4" role="status">
            <h5 class="alert-heading mb-2">Aucune commande trouvée</h5>
            <?php if ($hasFilters): ?>
                <p class="mb-3">Aucune commande ne correspond aux filtres sélectionnés.</p>
                <a class="btn btn-outline-secondary btn-sm" href="<?= BASE_URL ?>/commandes">Réinitialiser les filtres</a>
            <?php else: ?>
                <p class="mb-0">Aucune commande enregistrée pour le moment.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php foreach (($emprunts ?? []) as $emp): ?>
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center gap-2 flex-wrap">
                <div>
                    <strong>Commande #<?= (int)$emp['id'] ?></strong>
                    <span class="text-muted ms-2"><?= htmlspecialchars($emp['membre'] ?? '') ?></span>
                    <span class="text-muted ms-2">Date : <?= htmlspecialchars($emp['date_emprunt'] ?? '') ?></span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <?php
                        $st = $emp['statut'] ?? 'draft';
                        $badge = ['draft'=>'secondary','validated'=>'primary','delivered'=>'success','cancelled'=>'danger'][$st] ?? 'secondary';
                    ?>
                    <span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($st) ?></span>
                    <span class="fw-semibold"><?= number_format((float)($emp['total'] ?? 0), 2, ',', ' ') ?> Ar</span>
                    <a class="btn btn-sm btn-outline-primary" href="<?= BASE_URL ?>/commandes/<?= (int)$emp['id'] ?>">Voir détail</a>
                </div>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach (($emp['lignes'] ?? []) as $ligne): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center gap-2 flex-wrap">
                        <span>
                            <?= htmlspecialchars($ligne['titre'] ?? '') ?>
                            <small class="text-muted">(PU: <?= number_format((float)($ligne['unit_price'] ?? 0), 2, ',', ' ') ?> Ar × <?= (int)($ligne['quantite'] ?? 1) ?>)</small>
                        </span>
                        <?php if (!empty($ligne['date_retour'])): ?>
                            <span class="badge bg-success">Clôturé</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">En cours</span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
                <?php if (empty($emp['lignes'])): ?>
                    <li class="list-group-item text-muted">Aucune ligne.</li>
                <?php endif; ?>
            </ul>
        </div>
    <?php endforeach; ?>
    <?php if (empty($emprunts)): ?>
        <div class="alert alert-info">Aucune commande.</div>
    <?php endif; ?>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
