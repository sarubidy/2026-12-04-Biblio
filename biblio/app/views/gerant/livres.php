<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gérant — CRUD Livres</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pt-3 text-end"><a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/gerant/corbeille">Corbeille</a></div>
<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
        <h2 class="mb-0">Gestion des produits / livres (Gérant)</h2>
        <a class="btn btn-outline-primary" href="<?= BASE_URL ?>/gerant/categories">Gérer les catégories</a>
    </div>
    <?php if (!empty($flash)): ?><div class="alert alert-success"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/gerant/produits" class="card p-3 mb-4">
        <h5>Ajouter un produit</h5>
        <div class="row g-2">
            <div class="col-md-3"><input type="text" name="titre" class="form-control" placeholder="Nom du produit" required></div>
            <div class="col-md-3">
                <select name="id_auteur" class="form-select" required>
                    <?php foreach ($auteurs as $a): ?>
                        <option value="<?= $a['id'] ?>"><?= htmlspecialchars(trim($a['nom'] . ' ' . $a['prenoms'])) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="id_categorie" class="form-select" required>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['libelle']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2"><input type="number" name="prix_achat" class="form-control" placeholder="Prix d'achat (Ar)" min="0" step="0.01" required></div>
            <div class="col-md-2"><input type="number" name="prix_vente" class="form-control" placeholder="Prix de vente (Ar)" min="0" step="0.01" required></div>
            <div class="col-md-1"><input type="number" name="stock" class="form-control" value="1" min="0" title="Stock"></div>
            <div class="col-md-1"><button class="btn btn-success w-100" type="submit">Ajouter</button></div>
        </div>
    </form>

    <?php
    $filters += ['q' => '', 'categorie' => null, 'auteur' => null, 'statut' => '', 'sort' => 'id', 'dir' => 'DESC'];
    $hasFilters = $filters['q'] !== '' || $filters['categorie'] || $filters['auteur'] || $filters['statut'] !== '' || $filters['stock_max'] !== null;
    $retour = http_build_query(array_filter(array_merge($filters, ['page' => $pagination['page']]), fn($v) => $v !== '' && $v !== null));
    // En-tête triable : clic sur la colonne active = inverse le sens ; filtres conservés, retour page 1
    $th = function (string $key, string $label) use ($filters) {
        $actif = $filters['sort'] === $key;
        $next = $actif && $filters['dir'] === 'ASC' ? 'DESC' : 'ASC';
        $href = BASE_URL . '/gerant/produits?' . http_build_query(array_merge($filters, ['sort' => $key, 'dir' => $next]));
        $arrow = $actif ? ($filters['dir'] === 'ASC' ? ' ▲' : ' ▼') : '';
        $aria = $actif ? ' aria-sort="' . ($filters['dir'] === 'ASC' ? 'ascending' : 'descending') . '"' : '';
        return '<th' . $aria . '><a class="text-white text-decoration-none" href="' . htmlspecialchars($href) . '">' . $label . $arrow . '</a></th>';
    };
    ?>
    <form method="GET" action="<?= BASE_URL ?>/gerant/produits" class="row g-2 mb-3" data-live-search data-live-target="#results">
        <input type="hidden" name="sort" value="<?= htmlspecialchars($filters['sort']) ?>">
        <input type="hidden" name="dir" value="<?= htmlspecialchars($filters['dir']) ?>">
        <?php if ($filters['stock_max'] !== null): ?><input type="hidden" name="stock_max" value="<?= (int) $filters['stock_max'] ?>"><?php endif; ?>
        <div class="col-md-3">
            <input type="search" name="q" class="form-control" value="<?= htmlspecialchars($filters['q']) ?>" placeholder="Produit ou marque..." autocomplete="off">
        </div>
        <div class="col-md-2">
            <select name="categorie" class="form-select" onchange="this.form.requestSubmit()">
                <option value="">Toutes catégories</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int) $c['id'] ?>" <?= (int) $filters['categorie'] === (int) $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['libelle']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="auteur" class="form-select" onchange="this.form.requestSubmit()">
                <option value="">Toutes marques / fournisseurs</option>
                <?php foreach ($auteurs as $a): ?>
                    <option value="<?= (int) $a['id'] ?>" <?= (int) $filters['auteur'] === (int) $a['id'] ? 'selected' : '' ?>><?= htmlspecialchars(trim($a['nom'] . ' ' . $a['prenoms'])) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="statut" class="form-select" onchange="this.form.requestSubmit()">
                <option value="">Tous les stocks</option>
                <option value="en_stock" <?= $filters['statut'] === 'en_stock' ? 'selected' : '' ?>>En stock</option>
                <option value="rupture" <?= $filters['statut'] === 'rupture' ? 'selected' : '' ?>>En rupture</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button class="btn btn-primary w-100" type="submit">Filtrer</button>
            <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/gerant/produits">Reset</a>
        </div>
    </form>

    <div id="results">
    <?php if (empty($pagination['items'])): ?>
        <div class="alert alert-warning text-center py-4" role="status">
            <h5 class="alert-heading mb-2">Aucun produit trouvé</h5>
            <?php if ($hasFilters): ?>
                <p class="mb-3">Aucun produit ne correspond à votre recherche ou aux filtres sélectionnés.</p>
                <a class="btn btn-outline-secondary btn-sm" href="<?= BASE_URL ?>/gerant/produits">Réinitialiser les filtres</a>
            <?php else: ?>
                <p class="mb-0">Aucun produit enregistré pour le moment.</p>
            <?php endif; ?>
        </div>
    <?php else: ?>
    <table class="table table-bordered bg-white align-middle">
        <thead class="table-dark"><tr>
            <?= $th('id', 'ID') ?><?= $th('titre', 'Produit') ?><?= $th('auteur', 'Marque / Fournisseur') ?><?= $th('categorie', 'Catégorie') ?><?= $th('dispo', 'Stock') ?><th>Prix achat (Ar)</th><th>Prix vente (Ar)</th><th>Marge unitaire</th><th>Actions</th>
        </tr></thead>
        <tbody>
            <?php foreach ($pagination['items'] as $l): ?>
                <tr>
                    <form method="POST" action="<?= BASE_URL ?>/gerant/produits/<?= $l['id'] ?>/update">
                        <input type="hidden" name="retour" value="<?= htmlspecialchars($retour) ?>">
                        <td><?= $l['id'] ?></td>
                        <td><input type="text" name="titre" value="<?= htmlspecialchars($l['titre']) ?>" class="form-control form-control-sm"></td>
                        <td>
                            <select name="id_auteur" class="form-select form-select-sm">
                                <?php foreach ($auteurs as $a): ?>
                                    <option value="<?= $a['id'] ?>" <?= (int)$l['id_auteur'] === (int)$a['id'] ? 'selected' : '' ?>><?= htmlspecialchars($a['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <select name="id_categorie" class="form-select form-select-sm">
                                <?php foreach ($categories as $c): ?>
                                    <option value="<?= $c['id'] ?>" <?= (int)$l['id_categorie'] === (int)$c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['libelle']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td style="width:80px"><input type="number" name="stock" value="<?= (int) $l['disponible'] ?>" min="0" class="form-control form-control-sm"></td>
                        <td style="width:125px"><input type="number" name="prix_achat" value="<?= htmlspecialchars((string) $l['prix_achat']) ?>" min="0" step="0.01" class="form-control form-control-sm" required></td>
                        <td style="width:125px"><input type="number" name="prix_vente" value="<?= htmlspecialchars((string) $l['prix_vente']) ?>" min="0" step="0.01" class="form-control form-control-sm" required></td>
                        <td><?= number_format((float) $l['prix_vente'] - (float) $l['prix_achat'], 2, ',', ' ') ?> Ar</td>
                        <td class="d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-primary">Enregistrer</button>
                    </form>
                            <form method="POST" action="<?= BASE_URL ?>/gerant/produits/<?= $l['id'] ?>/delete" onsubmit="return confirm('Supprimer ce produit ?');">
                                <input type="hidden" name="retour" value="<?= htmlspecialchars($retour) ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Corbeille</button>
                            </form>
                        </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <nav class="d-flex justify-content-between align-items-center">
        <span>Page <?= $pagination['page'] ?> / <?= $pagination['totalPages'] ?> (<?= $pagination['total'] ?> produit<?= $pagination['total'] > 1 ? 's' : '' ?>)</span>
        <div class="btn-group">
            <?php if ($pagination['page'] > 1): ?>
                <a class="btn btn-outline-primary btn-sm" href="<?= BASE_URL ?>/gerant/produits?<?= htmlspecialchars(http_build_query(array_merge($filters, ['page' => $pagination['page'] - 1]))) ?>">Précédent</a>
            <?php endif; ?>
            <?php if ($pagination['page'] < $pagination['totalPages']): ?>
                <a class="btn btn-outline-primary btn-sm" href="<?= BASE_URL ?>/gerant/produits?<?= htmlspecialchars(http_build_query(array_merge($filters, ['page' => $pagination['page'] + 1]))) ?>">Suivant</a>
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
