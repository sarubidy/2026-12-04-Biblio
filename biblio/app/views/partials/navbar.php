<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/">Papeterie</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <?php $role = $user['role'] ?? 'visiteur'; ?>
                <?php if ($role !== 'administrateur'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/">Vitrine</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/produits">Produits</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/categories">Catégories</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/marques">Marques / Fournisseurs</a></li>
                <?php endif; ?>

                <?php if (in_array($role, ['utilisateur','gestionnaire','administrateur'], true)): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Espace Utilisateur</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/commandes">Commandes / Mouvements de stock</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/commandes/create">Nouvelle commande / sortie</a></li>
                    </ul>
                </li>
                <?php endif; ?>

                <?php if (in_array($role, ['gestionnaire','administrateur'], true)): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Espace Gestionnaire</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/gerant/produits">Produits / Fournitures</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/gerant/categories">Catégories</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/gerant/membres">Liste des membres</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/gestionnaire/rapport">Rapport d'activité</a></li>
                    </ul>
                </li>
                <?php endif; ?>

                <?php if ($role === 'administrateur'): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Espace Administrateur</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/dashboard">Dashboard</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/roles">CRUD Rôles</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/staff">Gestion des comptes</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/membres">Gestion des membres (rôles)</a></li>
                    </ul>
                </li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center text-white gap-2">
                <?php if (!empty($user)): ?>
                    <a href="<?= BASE_URL ?>/espace" class="btn btn-sm btn-outline-light">Mon espace</a>
                    <span class="badge bg-info text-dark"><?= htmlspecialchars($user['role'] ?? 'utilisateur') ?></span>
                    <small><?= htmlspecialchars($user['nom'] ?? '') ?></small>
                    <a href="<?= BASE_URL ?>/logout" class="btn btn-sm btn-outline-light">Déconnexion</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/login" class="btn btn-sm btn-outline-light">Connexion</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>