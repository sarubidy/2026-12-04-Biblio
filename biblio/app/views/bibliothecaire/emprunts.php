<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commandes & Mouvements</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Gestion des commandes / mouvements</h2>
        <a href="<?= BASE_URL ?>/commandes/create" class="btn btn-success">+ Nouvelle commande / sortie</a>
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
                <option value="en_retard" <?= $filters['statut'] === 'en_retard' ? 'selected' : '' ?>>En retard</option>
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
                    <strong>Commande #<?= $emp['id'] ?> — <?= htmlspecialchars($emp['membre']) ?> (<?= htmlspecialchars($emp['telephone']) ?>)</strong>
                    <span class="text-muted ms-2">Date : <?= htmlspecialchars($emp['date_emprunt'] ?? '') ?></span>
                </div>
                <a class="btn btn-sm btn-outline-primary" href="<?= BASE_URL ?>/commandes/<?= (int)$emp['id'] ?>">Voir détail</a>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($emp['lignes'] as $ligne): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><?= htmlspecialchars($ligne['titre']) ?></span>
                        <?php if ($ligne['date_retour']): ?>
                            <span class="badge bg-success">Clôturé le <?= htmlspecialchars($ligne['date_retour']) ?></span>
                        <?php else: ?>
                            <form method="POST" action="<?= BASE_URL ?>/commandes/retour/<?= $ligne['fille_id'] ?>" class="m-0">
                                <button type="submit" class="btn btn-sm btn-warning">Valider le retour</button>
                            </form>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
