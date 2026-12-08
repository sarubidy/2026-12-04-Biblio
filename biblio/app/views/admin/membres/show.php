<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail membre - Papeterie</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
    <style>
        body { background: #f5f7fb; color: #1f2937; }
        .admin-shell { max-width: 920px; margin: 0 auto; padding: 32px 16px; }
        .admin-top { background: #fff; border: 1px solid #e5e7eb; border-radius: 16px; padding: 24px; box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04); }
        .admin-title { font-size: 1.7rem; font-weight: 700; margin: 0; }
        .admin-sub { color: #6b7280; margin: 6px 0 0; }
        .card-soft { border: 1px solid #e5e7eb; border-radius: 16px; box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04); overflow: hidden; }
        .detail-label { font-size: .85rem; color: #6b7280; text-transform: uppercase; letter-spacing: .04em; margin-bottom: 4px; }
        .detail-value { font-size: 1rem; font-weight: 600; color: #111827; word-break: break-word; }
        .role-badge { display: inline-block; padding: 6px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 600; background: #eef2ff; color: #4338ca; }
        .role-administrateur { background: #fee2e2; color: #b91c1c; }
        .role-gestionnaire { background: #fef3c7; color: #b45309; }
        .role-utilisateur { background: #dcfce7; color: #15803d; }
        .role-visiteur { background: #e5e7eb; color: #374151; }
        .btn-soft { border-radius: 10px; }
    </style>
</head>
<body>
<?php
function roleBadgeClass($role) {
    $role = strtolower((string)$role);
    if ($role === 'administrateur') return 'role-administrateur';
    if ($role === 'gestionnaire') return 'role-gestionnaire';
    if ($role === 'utilisateur') return 'role-utilisateur';
    return 'role-visiteur';
}
$membre = $membre ?? [];
$roleName = (string)($membre['role'] ?? 'utilisateur');
$fullName = trim((string)($membre['nom'] ?? '') . ' ' . (string)($membre['prenoms'] ?? ''));
?>
<div class="admin-shell">
    <div class="admin-top mb-4">
        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
            <div>
                <p class="text-uppercase text-muted small mb-2 fw-semibold">Administration</p>
                <h1 class="admin-title">Détail du membre</h1>
                <p class="admin-sub">Informations du compte client / membre.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a class="btn btn-outline-secondary btn-soft" href="<?= BASE_URL ?>/admin/membres">Retour à la liste</a>
                <a class="btn btn-outline-danger btn-soft" href="<?= BASE_URL ?>/logout">Déconnexion</a>
            </div>
        </div>
    </div>

    <div class="card card-soft">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-4">
                <div>
                    <div class="text-muted small mb-1">Membre #<?= (int)($membre['id'] ?? 0) ?></div>
                    <h2 class="h4 mb-2"><?= htmlspecialchars($fullName !== '' ? $fullName : 'Membre', ENT_QUOTES, 'UTF-8') ?></h2>
                    <span class="role-badge <?= roleBadgeClass($roleName) ?>"><?= htmlspecialchars($roleName, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a class="btn btn-primary btn-soft" href="<?= BASE_URL ?>/admin/membres/<?= (int)$membre['id'] ?>/edit">Modifier</a>
                    <form method="post" action="<?= BASE_URL ?>/admin/membres/<?= (int)$membre['id'] ?>/delete" class="m-0" onsubmit="return confirm('Supprimer ce membre ? Cette action est irréversible.');">
                        <button type="submit" class="btn btn-outline-danger btn-soft">Supprimer</button>
                    </form>
                </div>
            </div>

            <hr class="my-4">

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="detail-label">Nom</div>
                    <div class="detail-value"><?= htmlspecialchars((string)($membre['nom'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
                </div>
                <div class="col-md-6">
                    <div class="detail-label">Prénoms</div>
                    <div class="detail-value"><?= htmlspecialchars((string)($membre['prenoms'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
                </div>
                <div class="col-md-6">
                    <div class="detail-label">Email</div>
                    <div class="detail-value"><?= htmlspecialchars((string)($membre['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
                </div>
                <div class="col-md-6">
                    <div class="detail-label">Téléphone</div>
                    <div class="detail-value"><?= htmlspecialchars((string)($membre['telephone'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
                </div>
                <div class="col-md-6">
                    <div class="detail-label">Rôle</div>
                    <div class="detail-value"><?= htmlspecialchars($roleName, ENT_QUOTES, 'UTF-8') ?></div>
                </div>
                <div class="col-md-6">
                    <div class="detail-label">Date de naissance</div>
                    <div class="detail-value"><?= htmlspecialchars((string)($membre['date_naissance'] ?? 'Non renseignée'), ENT_QUOTES, 'UTF-8') ?: 'Non renseignée' ?></div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
