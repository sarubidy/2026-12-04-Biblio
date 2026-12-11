<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/"><?= tr('brand.name') ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <?php $role = $user['role'] ?? 'visiteur'; ?>
                <?php if ($role !== 'administrateur'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/"><?= tr('nav.home') ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/produits"><?= tr('nav.products') ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/categories"><?= tr('nav.categories') ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/marques"><?= tr('nav.suppliers') ?></a></li>
                <?php endif; ?>

                <?php if (in_array($role, ['utilisateur','gestionnaire','administrateur'], true)): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><?= tr('nav.user_space') ?></a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/commandes"><?= tr('nav.orders') ?></a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/commandes/create"><?= tr('nav.new_order') ?></a></li>
                    </ul>
                </li>
                <?php endif; ?>

                <?php if (in_array($role, ['gestionnaire','administrateur'], true)): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><?= tr('nav.manager_space') ?></a>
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
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><?= tr('nav.admin_space') ?></a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/dashboard"><?= tr('nav.dashboard') ?></a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/roles">CRUD Rôles</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/staff">Gestion des comptes</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/membres">Gestion des membres (rôles)</a></li>
                    </ul>
                </li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center text-white gap-2">
                <?php if (!empty($user)): ?>
                    <?php $locale = I18n::current(); ?>
                    <form method="POST" action="<?= BASE_URL ?>/preferences/langue" class="d-flex align-items-center gap-1">
                        <input type="hidden" name="retour" value="<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? (BASE_URL . '/espace'), ENT_QUOTES, 'UTF-8') ?>">
                        <label for="language-choice" class="visually-hidden"><?= tr('language.label') ?></label>
                        <select id="language-choice" name="langue" class="form-select form-select-sm" aria-label="<?= tr('language.label') ?>" onchange="this.form.submit()">
                            <option value="fr" <?= $locale === 'fr' ? 'selected' : '' ?>>Français</option>
                            <option value="en" <?= $locale === 'en' ? 'selected' : '' ?>>English</option>
                        </select>
                        <noscript><button class="btn btn-sm btn-outline-light" type="submit">OK</button></noscript>
                    </form>
                <?php endif; ?>
                <?php if (!empty($user)): ?>
                    <a href="<?= BASE_URL ?>/espace" class="btn btn-sm btn-outline-light"><?= tr('nav.account') ?></a>
                    <span class="badge bg-info text-dark"><?= htmlspecialchars($user['role'] ?? 'utilisateur') ?></span>
                    <small><?= htmlspecialchars($user['nom'] ?? '') ?></small>
                    <a href="<?= BASE_URL ?>/logout" class="btn btn-sm btn-outline-light"><?= tr('nav.logout') ?></a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/login" class="btn btn-sm btn-outline-light"><?= tr('nav.login') ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<script src="<?= BASE_URL ?>/assets/js/network-status.js" defer></script>
