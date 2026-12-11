<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin — Tableau de bord</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-4">
        <div>
            <h2 class="mb-1">Tableau de bord</h2>
            <p class="text-muted mb-0">Vue d'ensemble de l'activité.</p>
        </div>
        <form method="GET" action="<?= BASE_URL ?>/admin/dashboard" class="d-flex gap-2 align-items-center">
            <label for="period" class="form-label mb-0 small text-muted">Période</label>
            <select name="period" id="period" class="form-select form-select-sm" onchange="this.form.submit()">
                <?php foreach (['7' => '7 jours', '30' => '30 jours', '90' => '90 jours', '365' => '1 an'] as $val => $label): ?>
                    <option value="<?= $val ?>" <?= (string)($metrics['periode'] ?? 30) === $val ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
            <noscript><button class="btn btn-sm btn-primary" type="submit">OK</button></noscript>
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="card p-3 border-primary h-100"><div class="text-muted small">Commandes du jour</div><div class="fs-2 fw-bold"><?= (int) $metrics['commandes_jour'] ?></div></div></div>
        <div class="col-md-3"><div class="card p-3 border-success h-100"><div class="text-muted small">Chiffre d'affaires (<?= (int)$metrics['periode'] ?> j)</div><div class="fs-2 fw-bold"><?= number_format((float)$metrics['chiffre_affaires'], 0, ',', ' ') ?> Ar</div></div></div>
        <div class="col-md-3"><div class="card p-3 border-warning h-100"><div class="text-muted small">Commandes en attente</div><div class="fs-2 fw-bold"><?= (int) $metrics['commandes_en_attente'] ?></div><div class="small text-muted">brouillon + validée</div></div></div>
        <div class="col-md-3"><div class="card p-3 border-info h-100"><div class="text-muted small">Commandes sur la période</div><div class="fs-2 fw-bold"><?= (int) $metrics['commandes_periode'] ?></div><div class="small text-muted">sur <?= (int)$metrics['periode'] ?> jours</div></div></div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="card p-3 h-100"><div class="text-muted small">Produits (actifs)</div><div class="fs-4 fw-semibold"><?= (int) $metrics['total_produits'] ?></div></div></div>
        <div class="col-md-3"><div class="card p-3 h-100"><div class="text-muted small">Exemplaires en stock</div><div class="fs-4 fw-semibold"><?= (int) $metrics['exemplaires_dispo'] ?></div></div></div>
        <div class="col-md-3"><div class="card p-3 h-100"><div class="text-muted small">Lignes en cours</div><div class="fs-4 fw-semibold"><?= (int) $metrics['emprunts_en_cours'] ?></div></div></div>
        <div class="col-md-3"><div class="card p-3 h-100"><div class="text-muted small">Membres (actifs)</div><div class="fs-4 fw-semibold"><?= (int) $metrics['total_membres'] ?></div></div></div>
    </div>

    <div class="card p-3 mb-4">
        <h5 class="mb-3">Évolution des commandes (<?= (int)$metrics['periode'] ?> derniers jours)</h5>
        <?php $evolution = $metrics['evolution'] ?? []; ?>
        <?php if (empty($evolution)): ?>
            <p class="text-muted mb-0">Aucune commande sur cette période.</p>
        <?php else: ?>
            <?php
                $maxNb = max(1, max(array_map(fn($r) => (int)$r['nb_commandes'], $evolution)));
                $chartW = 800; $chartH = 220; $padL = 40; $padB = 30; $padT = 10; $padR = 10;
                $innerW = $chartW - $padL - $padR; $innerH = $chartH - $padT - $padB;
                $n = count($evolution); $barW = max(8, ($innerW / max($n,1)) - 6);
            ?>
            <div class="table-responsive">
            <svg viewBox="0 0 <?= $chartW ?> <?= $chartH ?>" width="100%" height="<?= $chartH ?>" role="img" aria-label="Graphique en barres du nombre de commandes par jour">
                <line x1="<?= $padL ?>" y1="<?= $padT ?>" x2="<?= $padL ?>" y2="<?= $chartH-$padB ?>" stroke="#ccc"/>
                <line x1="<?= $padL ?>" y1="<?= $chartH-$padB ?>" x2="<?= $chartW-$padR ?>" y2="<?= $chartH-$padB ?>" stroke="#ccc"/>
                <?php foreach ($evolution as $i => $row):
                    $val = (int)$row['nb_commandes'];
                    $h = ($val / $maxNb) * $innerH;
                    $x = $padL + 6 + $i * ($innerW / max($n,1));
                    $y = $padT + $innerH - $h;
                ?>
                    <rect x="<?= $x ?>" y="<?= $y ?>" width="<?= $barW ?>" height="<?= max(1,$h) ?>" fill="#4f7fd6" rx="3">
                        <title><?= htmlspecialchars($row['jour']) ?> : <?= $val ?> commande(s), <?= number_format((float)$row['ca'], 0, ',', ' ') ?> Ar</title>
                    </rect>
                    <text x="<?= $x + $barW/2 ?>" y="<?= $chartH - 8 ?>" font-size="10" text-anchor="middle" fill="#666"><?= htmlspecialchars(substr($row['jour'], 5)) ?></text>
                    <text x="<?= $x + $barW/2 ?>" y="<?= max($padT+10, $y - 4) ?>" font-size="10" text-anchor="middle" fill="#333"><?= $val ?></text>
                <?php endforeach; ?>
                <text x="10" y="<?= $padT + 10 ?>" font-size="10" fill="#666"><?= $maxNb ?></text>
                <text x="10" y="<?= $chartH-$padB ?>" font-size="10" fill="#666">0</text>
            </svg>
            </div>
            <p class="small text-muted mb-0">Barres = nombre de commandes par jour (survoler pour voir le chiffre d'affaires du jour). Totaux cohérents avec la table <code>commande</code>.</p>
        <?php endif; ?>
    </div>

    <div class="card p-3">
        <h5>Répartition des utilisateurs par rôle (actifs)</h5>
        <table class="table mb-0">
            <thead><tr><th>Rôle</th><th>Nombre de comptes</th></tr></thead>
            <tbody>
                <?php foreach ($metrics['par_role'] as $r): ?>
                    <tr>
                        <td><span class="badge bg-dark"><?= htmlspecialchars($r['nom']) ?></span></td>
                        <td><?= (int) $r['total'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
