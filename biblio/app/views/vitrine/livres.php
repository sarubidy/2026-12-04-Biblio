<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catalogue des produits</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <h2 class="mb-3">Catalogue des produits</h2>

    <form method="GET" action="<?= BASE_URL ?>/produits" class="row g-2 mb-3" data-live-search data-live-target="#results">
        <input type="hidden" name="sort" value="<?= htmlspecialchars($filters['sort']) ?>">
        <input type="hidden" name="dir" value="<?= htmlspecialchars($filters['dir']) ?>">
        <div class="col-md-4">
            <input type="search" name="q" class="form-control" value="<?= htmlspecialchars($filters['q']) ?>" placeholder="Nom du produit ou marque..." autocomplete="off">
        </div>
        <div class="col-md-3">
            <select name="categorie" class="form-select">
                <option value="">Toutes catégories</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= (int)$filters['categorie'] === (int)$c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['libelle']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="auteur" class="form-select">
                <option value="">Toutes marques / fournisseurs</option>
                <?php foreach ($auteurs as $a): ?>
                    <option value="<?= $a['id'] ?>" <?= (int)$filters['auteur'] === (int)$a['id'] ? 'selected' : '' ?>><?= htmlspecialchars(trim($a['nom'] . ' ' . $a['prenoms'])) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button class="btn btn-primary w-100" type="submit">Filtrer</button>
            <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/produits">Reset</a>
        </div>
    </form>

    <div id="results">
    <?php if (empty($pagination['items'])): ?>
        <?php
        // Critères actifs, affichés dans le message pour expliquer l'absence de résultat
        $actifs = [];
        if ($filters['q'] !== '') {
            $actifs[] = 'recherche « ' . htmlspecialchars($filters['q']) . ' »';
        }
        foreach ($categories as $c) {
            if ((int) $filters['categorie'] === (int) $c['id']) {
                $actifs[] = 'catégorie « ' . htmlspecialchars($c['libelle']) . ' »';
            }
        }
        foreach ($auteurs as $a) {
            if ((int) $filters['auteur'] === (int) $a['id']) {
                $actifs[] = 'marque « ' . htmlspecialchars(trim($a['nom'] . ' ' . $a['prenoms'])) . ' »';
            }
        }
        ?>
        <div class="alert alert-warning text-center py-4" role="status">
            <h5 class="alert-heading mb-2">Aucun produit trouvé</h5>
            <?php if ($actifs): ?>
                <p class="mb-2">Aucun produit ne correspond à : <?= implode(', ', $actifs) ?>.</p>
                <p class="small mb-3">Vérifiez l'orthographe, essayez des mots plus courts ou retirez un filtre.</p>
                <a class="btn btn-outline-secondary btn-sm" href="<?= BASE_URL ?>/produits">Réinitialiser les filtres</a>
            <?php else: ?>
                <p class="mb-0">Le catalogue est vide pour le moment.</p>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-responsive bg-white rounded shadow-sm">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th><a class="text-white" href="<?= BASE_URL ?>/produits?<?= http_build_query(array_merge($filters, ['sort' => 'titre', 'dir' => $filters['dir'] === 'ASC' ? 'DESC' : 'ASC'])) ?>">Produit</a></th>
                        <th><a class="text-white" href="<?= BASE_URL ?>/produits?<?= http_build_query(array_merge($filters, ['sort' => 'auteur', 'dir' => $filters['dir'] === 'ASC' ? 'DESC' : 'ASC'])) ?>">Marque / Fournisseur</a></th>
                        <th><a class="text-white" href="<?= BASE_URL ?>/produits?<?= http_build_query(array_merge($filters, ['sort' => 'categorie', 'dir' => $filters['dir'] === 'ASC' ? 'DESC' : 'ASC'])) ?>">Catégorie</a></th>
                        <th><a class="text-white" href="<?= BASE_URL ?>/produits?<?= http_build_query(array_merge($filters, ['sort' => 'prix', 'dir' => $filters['dir'] === 'ASC' ? 'DESC' : 'ASC'])) ?>">Prix</a></th>
                        <th><a class="text-white" href="<?= BASE_URL ?>/produits?<?= http_build_query(array_merge($filters, ['sort' => 'dispo', 'dir' => $filters['dir'] === 'ASC' ? 'DESC' : 'ASC'])) ?>">Dispo</a></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pagination['items'] as $l): ?>
                        <tr>
                            <td><?= htmlspecialchars($l['titre']) ?></td>
                            <td><?= htmlspecialchars(trim($l['auteur_nom'] . ' ' . $l['auteur_prenoms'])) ?></td>
                            <td><?= htmlspecialchars($l['categorie']) ?></td>
                            <td><?= number_format((float)($l['prix'] ?? 0), 2, ',', ' ') ?> Ar</td>
                            <td><span class="badge <?= $l['disponible'] > 0 ? 'bg-success' : 'bg-danger' ?>"><?= (int) $l['disponible'] ?></span></td>
                            <td><a href="<?= BASE_URL ?>/produits/<?= (int) $l['id'] ?>" class="btn btn-sm btn-outline-primary">Détail</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <nav class="mt-3 d-flex justify-content-between align-items-center">
            <span>Page <?= $pagination['page'] ?> / <?= $pagination['totalPages'] ?> (<?= $pagination['total'] ?> produits)</span>
            <div class="btn-group">
                <?php if ($pagination['page'] > 1): ?>
                    <a class="btn btn-outline-primary btn-sm" href="<?= BASE_URL ?>/produits?<?= http_build_query(array_merge($filters, ['page' => $pagination['page'] - 1])) ?>">Précédent</a>
                <?php endif; ?>
                <?php if ($pagination['page'] < $pagination['totalPages']): ?>
                    <a class="btn btn-outline-primary btn-sm" href="<?= BASE_URL ?>/produits?<?= http_build_query(array_merge($filters, ['page' => $pagination['page'] + 1])) ?>">Suivant</a>
                <?php endif; ?>
            </div>
        </nav>
    <?php endif; ?>
    </div>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/search-debounce.js"></script>
</body>
</html>