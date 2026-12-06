<?php
function e($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

$o = $objet;
$images = $o['images'] ?? [];
// Les images en BDD sont stockées en chemin relatif (ex: "assets/images/i3.jpg")
// On préfixe avec BASE_URL pour le rendu HTML
$imagePrincipale = !empty($images) ? BASE_URL . '/' . $images[0]['nom_image'] : BASE_URL . '/assets/images/placeholder.png';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($o['nom']) ?> — ÉchangeTroc</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="icon" href="<?= BASE_URL ?>/assets/images/i7.png" type="image/png">
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="<?= BASE_URL ?>/">
                <img src="<?= BASE_URL ?>/assets/images/i7.png" alt="Logo ÉchangeTroc">
                ÉchangeTroc
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"
                    aria-controls="navMenu" aria-expanded="false" aria-label="Menu">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/home">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Objets</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Comment ça marche</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>
                </ul>
                <div class="d-flex gap-2">
                    <a href="<?= BASE_URL ?>/login" class="nav-link btn-login">Se connecter</a>
                    <a href="<?= BASE_URL ?>/register" class="nav-link btn-login" style="background: transparent; border: 2px solid #fff;">S'inscrire</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- ===== BREADCRUMB ===== -->
    <section class="breadcrumb-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/home">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="#">Objets</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= e($o['nom']) ?></li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- ===== DÉTAIL OBJET ===== -->
    <section class="objet-detail-section">
        <div class="container">
            <div class="row g-5">

                <!-- ===== COLONNE GAUCHE : IMAGES ===== -->
                <div class="col-lg-7">
                    <div class="objet-gallery">
                        <!-- Image principale -->
                        <div class="main-image-wrapper">
                            <span class="badge-category-detail"><?= e($o['categorie']) ?></span>
                            <span class="badge-status-detail badge-status-<?= strtolower(str_replace(' ', '-', $o['status'])) ?>">
                                <?= e($o['status']) ?>
                            </span>
                            <img id="mainImage" src="<?= e($imagePrincipale) ?>" alt="<?= e($o['nom']) ?>" class="main-image">
                        </div>

                        <!-- Miniatures -->
                        <?php if (count($images) > 1): ?>
                        <div class="thumbnails-row">
                            <?php foreach ($images as $index => $img): 
                                $imgPath = BASE_URL . '/' . $img['nom_image'];
                            ?>
                            <div class="thumbnail-item <?= $index === 0 ? 'active' : '' ?>" 
                                 onclick="changeImage('<?= e($imgPath) ?>', this)">
                                <img src="<?= e($imgPath) ?>" alt="Image <?= $index + 1 ?>">
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- ===== COLONNE DROITE : INFOS ===== -->
                <div class="col-lg-5">
                    <div class="objet-info-card">
                        <!-- Titre & Prix -->
                        <h1 class="objet-title"><?= e($o['nom']) ?></h1>
                        
                        <?php if ($o['prix_estim']): ?>
                        <div class="objet-price">
                            <span class="price-label">Prix estimé</span>
                            <span class="price-value"><?= number_format($o['prix_estim'], 0, ',', ' ') ?> Ar</span>
                        </div>
                        <?php endif; ?>

                        <!-- Badges infos rapides -->
                        <div class="objet-meta">
                            <div class="meta-item">
                                <span class="meta-icon">📂</span>
                                <div>
                                    <span class="meta-label">Catégorie</span>
                                    <span class="meta-value"><?= e($o['categorie']) ?></span>
                                </div>
                            </div>
                            <div class="meta-item">
                                <span class="meta-icon">📋</span>
                                <div>
                                    <span class="meta-label">Status</span>
                                    <span class="meta-value"><?= e($o['status']) ?></span>
                                </div>
                            </div>
                            <div class="meta-item">
                                <span class="meta-icon">🖼️</span>
                                <div>
                                    <span class="meta-label">Photos</span>
                                    <span class="meta-value"><?= count($images) ?> image(s)</span>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="objet-description">
                            <h5>Description</h5>
                            <p><?= nl2br(e($o['description'])) ?></p>
                        </div>

                        <!-- Propriétaire -->
                        <div class="owner-card">
                            <div class="owner-header">
                                <div class="owner-avatar">
                                    <?= strtoupper(mb_substr($o['proprio_prenom'], 0, 1)) ?><?= strtoupper(mb_substr($o['proprio_nom'], 0, 1)) ?>
                                </div>
                                <div class="owner-info">
                                    <h6><?= e($o['proprio_prenom']) ?> <?= e(mb_substr($o['proprio_nom'], 0, 1)) ?>.</h6>
                                    <span class="owner-since">Membre depuis <?= date('M Y', strtotime($o['proprio_inscription'])) ?></span>
                                </div>
                            </div>
                            <div class="owner-contact">
                                <div class="contact-item">
                                    <span>📧</span>
                                    <span><?= e($o['proprio_email']) ?></span>
                                </div>
                                <div class="contact-item">
                                    <span>📞</span>
                                    <span><?= e($o['proprio_telephone']) ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="objet-actions">
                            <a href="#" class="btn-propose-exchange">
                                🤝 Proposer un échange
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand">
                        <img src="<?= BASE_URL ?>/assets/images/i7.png" alt="Logo">
                        <span>ÉchangeTroc</span>
                    </div>
                    <p>La plateforme d'échange d'objets entre particuliers. Donnez une seconde vie à vos affaires tout en faisant de belles rencontres.</p>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5>Navigation</h5>
                    <a href="<?= BASE_URL ?>/home">Accueil</a>
                    <a href="#">Objets</a>
                    <a href="#">Catégories</a>
                    <a href="#">Contact</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5>Mon compte</h5>
                    <a href="<?= BASE_URL ?>/login">Se connecter</a>
                    <a href="<?= BASE_URL ?>/register">S'inscrire</a>
                    <a href="#">Mes échanges</a>
                    <a href="#">Mon profil</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5>Contact</h5>
                    <p>📧 echange@gmail.com</p>
                    <p>📞 +261 3 123 456 789</p>
                    <p>📍 ITU, Andoharanofotsy</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 ÉchangeTroc ETU003951 ETU004367 ETU003993</p>
            </div>
        </div>
    </footer>

    <script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        // Changer l'image principale au clic sur les miniatures
        function changeImage(src, el) {
            document.getElementById('mainImage').src = src;
            document.querySelectorAll('.thumbnail-item').forEach(t => t.classList.remove('active'));
            el.classList.add('active');
        }
    </script>
</body>
</html>
