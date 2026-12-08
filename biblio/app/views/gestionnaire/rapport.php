<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport gestionnaire — Papeterie</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        body { background: #f5f7fb; }
        .page-wrap { max-width: 1150px; margin: 0 auto; padding: 28px 16px 40px; }
        .soft-card { background:#fff; border:1px solid #e7eaf0; border-radius:16px; box-shadow:0 6px 18px rgba(15,23,42,.04); }
        .stat { padding:20px; }
        .stat .label { color:#6b7280; font-size:.9rem; }
        .stat .value { font-size:1.8rem; font-weight:700; color:#1f2937; }
        .table thead th { color:#6b7280; font-size:.85rem; text-transform:uppercase; letter-spacing:.03em; border-top:0; }
        .pill { display:inline-block; padding:4px 10px; border-radius:999px; font-size:.78rem; font-weight:600; }
        .pill-ok { background:#dcfce7; color:#166534; }
        .pill-warn { background:#fef3c7; color:#92400e; }
        .pill-bad { background:#fee2e2; color:#b91c1c; }
    </style>
</head>
<body>
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="page-wrap">
    <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Rapport d'activité</h1>
            <p class="text-muted mb-0">Vue d'ensemble pour le gestionnaire : stocks, articles et mouvements.</p>
        </div>
        <a href="<?= BASE_URL ?>/espace" class="btn btn-outline-primary">Retour à mon espace</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4 col-lg-2"><div class="soft-card stat"><div class="label">Articles</div><div class="value"><?= (int)$stats['total_articles'] ?></div></div></div>
        <div class="col-md-4 col-lg-2"><div class="soft-card stat"><div class="label">Stock total</div><div class="value"><?= (int)$stats['stock_total'] ?></div></div></div>
        <div class="col-md-4 col-lg-2"><div class="soft-card stat"><div class="label">Ruptures</div><div class="value"><?= (int)$stats['articles_rupture'] ?></div></div></div>
        <div class="col-md-4 col-lg-2"><div class="soft-card stat"><div class="label">Membres</div><div class="value"><?= (int)$stats['total_membres'] ?></div></div></div>
        <div class="col-md-4 col-lg-2"><div class="soft-card stat"><div class="label">Mouvements</div><div class="value"><?= (int)$stats['emprunts_total'] ?></div></div></div>
        <div class="col-md-4 col-lg-2"><div class="soft-card stat"><div class="label">En cours</div><div class="value"><?= (int)$stats['emprunts_en_cours'] ?></div></div></div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="soft-card p-4 h-100">
                <h2 class="h5 mb-3">État des stocks (articles)</h2>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Article</th><th>Stock</th><th>Statut</th></tr></thead>
                        <tbody>
                        <?php if (empty($lowStock)): ?>
                            <tr><td colspan="3" class="text-muted">Aucune donnée de stock.</td></tr>
                        <?php else: foreach ($lowStock as $row): 
                            $s = (int)($row['stock'] ?? 0);
                            $class = $s <= 0 ? 'pill-bad' : ($s <= 3 ? 'pill-warn' : 'pill-ok');
                            $label = $s <= 0 ? 'Rupture' : ($s <= 3 ? 'Faible' : 'OK');
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($row['titre'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= $s ?></td>
                                <td><span class="pill <?= $class ?>"><?= $label ?></span></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="soft-card p-4 h-100">
                <h2 class="h5 mb-3">Mouvements récents</h2>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Article</th><th>Membre</th><th>Date</th><th>Statut</th></tr></thead>
                        <tbody>
                        <?php if (empty($recentEmprunts)): ?>
                            <tr><td colspan="4" class="text-muted">Aucun mouvement.</td></tr>
                        <?php else: foreach ($recentEmprunts as $e): 
                            $ret = $e['date_retour_effectif'] ?? null;
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($e['titre'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars(trim(($e['nom'] ?? '') . ' ' . ($e['prenoms'] ?? '')), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($e['date_emprunt'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php if ($ret): ?>
                                        <span class="pill pill-ok">Retourné</span>
                                    <?php else: ?>
                                        <span class="pill pill-warn">En cours</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
