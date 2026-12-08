<!-- app/views/livres/index.php -->
<h1>Catalogue des produits</h1>

<form method="GET" action="<?= $baseUrl ?>/produits">
    <input type="text" name="q" value="<?= htmlspecialchars($filters['q']) ?>" placeholder="Titre ou auteur...">
    <select name="categorie">
        <option value="">Toutes catégories</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= (int)$filters['categorie'] === (int)$cat['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['libelle']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <input type="hidden" name="sort" value="<?= htmlspecialchars($filters['sort']) ?>">
    <input type="hidden" name="dir" value="<?= htmlspecialchars($filters['dir']) ?>">
    <button type="submit">Filtrer / Rechercher</button>
    <a href="<?= $baseUrl ?>/produits">Réinitialiser</a>
</form>

<?php if (empty($pagination['items'])): ?>
    <p>Aucun produit trouvé pour ces critères.</p>
<?php else: ?>
    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th><a href="<?= $baseUrl ?>/livres?<?= http_build_query(array_merge($filters, ['sort' => 'titre', 'dir' => $filters['dir'] === 'ASC' ? 'DESC' : 'ASC'])) ?>">Titre</a></th>
                <th><a href="<?= $baseUrl ?>/livres?<?= http_build_query(array_merge($filters, ['sort' => 'auteur', 'dir' => $filters['dir'] === 'ASC' ? 'DESC' : 'ASC'])) ?>">Auteur</a></th>
                <th><a href="<?= $baseUrl ?>/livres?<?= http_build_query(array_merge($filters, ['sort' => 'categorie', 'dir' => $filters['dir'] === 'ASC' ? 'DESC' : 'ASC'])) ?>">Catégorie</a></th>
                <th><a href="<?= $baseUrl ?>/livres?<?= http_build_query(array_merge($filters, ['sort' => 'dispo', 'dir' => $filters['dir'] === 'ASC' ? 'DESC' : 'ASC'])) ?>">Disponibles</a></th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pagination['items'] as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['titre']) ?></td>
                    <td><?= htmlspecialchars(trim($item['auteur_nom'] . ' ' . $item['auteur_prenoms'])) ?></td>
                    <td><?= htmlspecialchars($item['categorie']) ?></td>
                    <td><?= (int) $item['disponible'] ?></td>
                    <td><a href="<?= $baseUrl ?>/livres/<?= (int) $item['id'] ?>">Voir détail</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p>
        Page <?= $pagination['page'] ?> / <?= $pagination['totalPages'] ?> (<?= $pagination['total'] ?> résultat(s))
        <?php if ($pagination['page'] > 1): ?>
            <a href="<?= $baseUrl ?>/livres?<?= http_build_query(array_merge($filters, ['page' => $pagination['page'] - 1])) ?>">Précédent</a>
        <?php endif; ?>
        <?php if ($pagination['page'] < $pagination['totalPages']): ?>
            <a href="<?= $baseUrl ?>/livres?<?= http_build_query(array_merge($filters, ['page' => $pagination['page'] + 1])) ?>">Suivant</a>
        <?php endif; ?>
    </p>
<?php endif; ?>