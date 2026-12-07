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
            <span> | Connecté : <?= htmlspecialchars($user['nom'] ?? '') ?> (<?= htmlspecialchars($user['role'] ?? 'membre') ?>)</span>
            <a href="<?= $baseUrl ?>/logout" style="margin-left:10px;">Déconnexion</a>
        <?php endif; ?>
    </nav>
    <hr>
    <main>
        <?= $content ?? '' ?>
    </main>
</body>
</html>