<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/">Bibliothèque</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/">Vitrine</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/livres">Livres</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/categories">Catégories</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/auteurs">Auteurs</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Bibliothécaire</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/emprunts">Emprunts & Retours</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/emprunts/create">Valider un emprunt</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Gérant</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/gerant/livres">CRUD Livres</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/gerant/membres">Liste Membres</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Admin</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/dashboard">Dashboard</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/roles">CRUD Rôles</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/staff">Gérants & Bibliothécaires</a></li>
                    </ul>
                </li>
            </ul>
            <div class="d-flex align-items-center text-white gap-2">
                <?php if (!empty($user)): ?>
                    <span class="badge bg-info text-dark"><?= htmlspecialchars($user['role'] ?? 'membre') ?></span>
                    <small><?= htmlspecialchars($user['nom'] ?? '') ?></small>
                    <a href="<?= BASE_URL ?>/logout" class="btn btn-sm btn-outline-light">Déconnexion</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/login" class="btn btn-sm btn-outline-light">Connexion</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>