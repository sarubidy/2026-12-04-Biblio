<!-- app/views/livres/show.php -->
<p><a href="<?= $baseUrl ?>/produits">← Retour à la liste</a></p>

<h1><?= htmlspecialchars($produit['titre']) ?></h1>
<ul>
    <li><strong>Auteur :</strong> <?= htmlspecialchars(trim($produit['auteur_nom'] . ' ' . $produit['auteur_prenoms'])) ?></li>
    <li><strong>Catégorie :</strong> <?= htmlspecialchars($produit['categorie']) ?></li>
    <li><strong>Exemplaires disponibles :</strong> <?= (int) $produit['disponible'] ?></li>
</ul>

<h2>Historique des emprunts</h2>
<?php if (empty($produit['emprunts'])): ?>
    <p>Aucun emprunt enregistré pour ce produit.</p>
<?php else: ?>
    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>Membre</th>
                <th>Date d'emprunt</th>
                <th>Date de retour</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produit['emprunts'] as $emp): ?>
                <tr>
                    <td><?= htmlspecialchars(trim($emp['membre_nom'] . ' ' . $emp['membre_prenoms'])) ?></td>
                    <td><?= htmlspecialchars($emp['date_emprunt']) ?></td>
                    <td><?= htmlspecialchars($emp['date_retour'] ?? '—') ?></td>
                    <td><?= $emp['date_retour'] ? 'Rendu' : 'En cours' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>