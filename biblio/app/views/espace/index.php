<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon espace — Papeterie</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        body { background: #f5f7fb; }
        .page-wrap { max-width: 1100px; margin: 0 auto; padding: 28px 16px 40px; }
        .hero-card { background: linear-gradient(135deg, #1f4b99, #4f7fd6); color: #fff; border-radius: 20px; padding: 28px; box-shadow: 0 10px 30px rgba(31,75,153,.18); }
        .hero-card p { color: rgba(255,255,255,.88); margin-bottom: 0; }
        .soft-card { background: #fff; border: 1px solid #e7eaf0; border-radius: 16px; box-shadow: 0 6px 18px rgba(15,23,42,.04); }
        .stat { padding: 20px; }
        .stat .label { color: #6b7280; font-size: .9rem; }
        .stat .value { font-size: 1.8rem; font-weight: 700; color: #1f2937; }
        .action-card { display: block; text-decoration: none; color: inherit; padding: 20px; height: 100%; transition: transform .12s ease, box-shadow .12s ease; }
        .action-card:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(15,23,42,.08); color: inherit; }
        .action-icon { width: 44px; height: 44px; border-radius: 12px; display:flex; align-items:center; justify-content:center; background:#eef4ff; color:#1f4b99; font-weight:700; margin-bottom: 14px; }
        .action-title { font-weight: 700; margin-bottom: 6px; color: #1f2937; }
        .action-desc { color: #6b7280; font-size: .94rem; margin: 0; }
        .role-pill { display:inline-block; padding: 6px 12px; border-radius: 999px; background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.25); font-size: .85rem; }
    </style>
</head>
<body>
<?php $role = $user['role'] ?? 'utilisateur'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<div class="page-wrap">
    <div class="hero-card mb-4">
        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
            <div>
                <div class="role-pill mb-3">Rôle : <?= htmlspecialchars($role, ENT_QUOTES, 'UTF-8') ?></div>
                <h1 class="h2 fw-bold mb-2">Bonjour, <?= htmlspecialchars($user['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?> 👋</h1>
                <p>
                    <?php if ($role === 'administrateur'): ?>
                        Vous gérez les comptes, les rôles et les droits d’accès.
                    <?php elseif ($role === 'gestionnaire'): ?>
                        Vous supervisez l’activité et la gestion des articles.
                    <?php elseif ($role === 'utilisateur'): ?>
                        Vous pouvez saisir les commandes et suivre les mouvements.
                    <?php else: ?>
                        Bienvenue sur l’espace Papeterie.
                    <?php endif; ?>
                </p>
            </div>
            <a href="<?= BASE_URL ?>/profil" class="btn btn-light">Mon profil</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="soft-card stat"><div class="label">Membres</div><div class="value"><?= (int)($stats['membres'] ?? 0) ?></div></div></div>
        <div class="col-md-4"><div class="soft-card stat"><div class="label">Articles / Produits</div><div class="value"><?= (int)($stats['articles'] ?? 0) ?></div></div></div>
        <div class="col-md-4"><div class="soft-card stat"><div class="label">Commandes / Emprunts</div><div class="value"><?= (int)($stats['emprunts'] ?? 0) ?></div></div></div>
    </div>

    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="h5 mb-0">Actions disponibles</h2>
    </div>

    <div class="row g-3">
        <?php if ($role === 'utilisateur'): ?>
            <div class="col-md-4"><a class="soft-card action-card" href="<?= BASE_URL ?>/commandes/create"><div class="action-icon">+</div><div class="action-title">Saisir une commande</div><p class="action-desc">Enregistrer une nouvelle commande / mouvement.</p></a></div>
            <div class="col-md-4"><a class="soft-card action-card" href="<?= BASE_URL ?>/commandes"><div class="action-icon">↻</div><div class="action-title">Voir les mouvements</div><p class="action-desc">Consulter la liste des commandes et retours.</p></a></div>
            <div class="col-md-4"><a class="soft-card action-card" href="<?= BASE_URL ?>/produits"><div class="action-icon">▦</div><div class="action-title">Consulter le catalogue</div><p class="action-desc">Voir les articles disponibles.</p></a></div>
        <?php endif; ?>

        <?php if ($role === 'gestionnaire'): ?>
            <div class="col-md-4"><a class="soft-card action-card" href="<?= BASE_URL ?>/gerant/produits"><div class="action-icon">▦</div><div class="action-title">Gérer les articles</div><p class="action-desc">Ajouter, modifier ou supprimer des articles.</p></a></div>
            <div class="col-md-4"><a class="soft-card action-card" href="<?= BASE_URL ?>/gerant/membres"><div class="action-icon">◎</div><div class="action-title">Voir les membres</div><p class="action-desc">Consulter la liste des membres inscrits.</p></a></div>
            <div class="col-md-4"><a class="soft-card action-card" href="<?= BASE_URL ?>/commandes"><div class="action-icon">↻</div><div class="action-title">Suivre les mouvements</div><p class="action-desc">Contrôler les commandes et retours.</p></a></div>
            <div class="col-md-4"><a class="soft-card action-card" href="<?= BASE_URL ?>/gestionnaire/rapport"><div class="action-icon">📊</div><div class="action-title">Rapport d'activité</div><p class="action-desc">Voir les indicateurs de stock et d'activité.</p></a></div>
        <?php endif; ?>

        <?php if ($role === 'administrateur'): ?>
            <div class="col-md-4"><a class="soft-card action-card" href="<?= BASE_URL ?>/admin/membres"><div class="action-icon">◎</div><div class="action-title">Gérer les comptes</div><p class="action-desc">Créer, modifier, supprimer des comptes et assigner les rôles.</p></a></div>
            <div class="col-md-4"><a class="soft-card action-card" href="<?= BASE_URL ?>/admin/staff"><div class="action-icon">⚙</div><div class="action-title">Comptes & rôles (staff)</div><p class="action-desc">Gérer les comptes du personnel et leurs rôles.</p></a></div>
            <div class="col-md-4"><a class="soft-card action-card" href="<?= BASE_URL ?>/admin/dashboard"><div class="action-icon">▣</div><div class="action-title">Dashboard</div><p class="action-desc">Voir les indicateurs de l’application.</p></a></div>
        <?php endif; ?>

        <div class="col-md-4"><a class="soft-card action-card" href="<?= BASE_URL ?>/profil"><div class="action-icon">🔒</div><div class="action-title">Changer mon mot de passe</div><p class="action-desc">Mettre à jour votre mot de passe en toute sécurité.</p></a></div>
    </div>
</div>

<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
