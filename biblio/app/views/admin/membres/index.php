<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Gestion des membres - Papeterie</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
    <style>
        body { background: #f5f7fb; color: #1f2937; }
        .admin-shell { max-width: 1200px; margin: 0 auto; padding: 32px 16px; }
        .admin-top { background: #fff; border: 1px solid #e5e7eb; border-radius: 16px; padding: 24px; box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04); }
        .admin-title { font-size: 1.75rem; font-weight: 700; margin: 0; }
        .admin-sub { color: #6b7280; margin: 6px 0 0; }
        .card-soft { border: 1px solid #e5e7eb; border-radius: 16px; box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04); overflow: hidden; }
        .table thead th { background: #f8fafc; color: #374151; font-weight: 600; border-bottom: 1px solid #e5e7eb; white-space: nowrap; }
        .table td { vertical-align: middle; }
        .role-badge { display: inline-block; padding: 6px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 600; background: #eef2ff; color: #4338ca; }
        .role-administrateur { background: #fee2e2; color: #b91c1c; }
        .role-gestionnaire { background: #fef3c7; color: #b45309; }
        .role-utilisateur { background: #dcfce7; color: #15803d; }
        .role-visiteur { background: #e5e7eb; color: #374151; }
        .btn-soft { border-radius: 10px; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; }
        @media (max-width: 768px) {
            .admin-top { padding: 18px; }
            .admin-title { font-size: 1.4rem; }
        }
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
?>
<div class="admin-shell">
    <div class="admin-top mb-4">
        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
            <div>
                <p class="text-uppercase text-muted small mb-2 fw-semibold">Administration</p>
                <h1 class="admin-title">Gestion des membres - Papeterie</h1>
                <p class="admin-sub">Gérez les comptes et assignez les rôles : Visiteur, Utilisateur, Gestionnaire, Administrateur.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a class="btn btn-primary btn-soft" href="<?= BASE_URL ?>/admin/membres/create">+ Nouveau membre</a>
                <a class="btn btn-outline-danger btn-soft" href="<?= BASE_URL ?>/logout">Déconnexion</a>
            </div>
        </div>
    </div>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success border-0 shadow-sm">
            <?php
                $messages = [
                    'created' => 'Membre créé avec succès.',
                    'updated' => 'Membre mis à jour avec succès.',
                    'deleted' => 'Membre supprimé avec succès.',
                    'forbidden' => 'Action refusée : vous ne pouvez pas supprimer votre propre compte.'
                ];
                echo htmlspecialchars($messages[$success] ?? 'Action effectuée.', ENT_QUOTES, 'UTF-8');
            ?>
        </div>
    <?php endif; ?>

    <div class="card card-soft">
        <div class="card-body border-bottom bg-white">
            <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                <div>
                    <h2 class="h5 mb-1">Liste des membres</h2>
                    <div class="text-muted small"><?= count($membres ?? []) ?> compte(s)</div>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénoms</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Rôle</th>
                        <th style="min-width: 170px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach (($membres ?? []) as $m): ?>
                    <?php $roleName = (string)($m['role'] ?? 'membre'); ?>
                    <tr>
                        <td class="text-muted">#<?= (int)$m['id'] ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($m['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($m['prenoms'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($m['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($m['telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><span class="role-badge <?= roleBadgeClass($roleName) ?>"><?= htmlspecialchars($roleName, ENT_QUOTES, 'UTF-8') ?></span></td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-sm btn-outline-secondary btn-soft" href="<?= BASE_URL ?>/admin/membres/<?= (int)$m['id'] ?>">Voir</a>
                                <a class="btn btn-sm btn-outline-primary btn-soft" href="<?= BASE_URL ?>/admin/membres/<?= (int)$m['id'] ?>/edit">Modifier</a>
                                <form method="post" action="<?= BASE_URL ?>/admin/membres/<?= (int)$m['id'] ?>/delete" onsubmit="return confirm('Supprimer ce membre ?');" class="m-0">
                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-soft">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($membres)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-5">Aucun membre pour le moment.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
