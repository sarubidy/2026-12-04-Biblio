<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title ?? 'Bibliothèque') ?></title>
</head>
<body>
    <nav>
        <a href="<?= $baseUrl ?>/livres">Catalogue (Livres)</a>
        <?php if (!empty($user)): ?>
            <span> | Connecté : <?= htmlspecialchars($user['nom']) ?> (<?= htmlspecialchars($user['role']) ?>)</span>
        <?php endif; ?>
    </nav>
    <hr>
    <main>
        <?= $content ?? '' ?>
    </main>
</body>
</html>