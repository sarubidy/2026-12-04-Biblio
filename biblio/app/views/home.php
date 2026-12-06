<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ÉchangeTroc - Échangez vos objets</title>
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
                        <a class="nav-link active" href="<?= BASE_URL ?>/home">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Objets</a>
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

    <!-- ===== HERO SECTION ===== -->
    <section class="hero-section">
        <div class="hero-content">
            <h1>Échangez vos objets,<br><span>partagez l'aventure</span></h1>
            <p>Donnez une seconde vie à vos objets en les échangeant avec d'autres passionnés. Gratuit, écologique et humain.</p>
            <div>
                <a href="<?= BASE_URL ?>/register" class="btn-hero">Commencer maintenant</a>
                <a href="#objets" class="btn-hero-outline">Voir les objets</a>
            </div>
        </div>
    </section>

    <!-- ===== COMMENT ÇA MARCHE ===== -->
    <section class="how-it-works" id="comment">
        <div class="container">
            <div class="section-title">
                <h2>Comment ça marche ?</h2>
                <div class="divider"></div>
                <p>En trois étapes simples, échangez vos objets avec d'autres membres de la communauté.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-icon">📸</div>
                        <h5>1. Publiez votre objet</h5>
                        <p>Prenez une photo, ajoutez une description et publiez votre annonce en quelques clics.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-icon">🤝</div>
                        <h5>2. Trouvez un échange</h5>
                        <p>Parcourez les objets disponibles et proposez un échange à un autre membre.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-icon">🎉</div>
                        <h5>3. Échangez !</h5>
                        <p>Convenez d'un lieu de rencontre et procédez à l'échange en toute confiance.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== OBJETS DISPONIBLES ===== -->
    <section class="objects-section" id="objets">
        <div class="container">
            <div class="section-title">
                <h2>Objets disponibles</h2>
                <div class="divider"></div>
                <p>Découvrez les derniers objets proposés à l'échange par notre communauté.</p>
            </div>
            <div class="row g-4">
                <!-- Objet 1 - Laptop -->
                <div class="col-md-4">
                    <div class="card object-card">
                        <a href="<?= BASE_URL ?>/objet/1" class="card-img-wrapper" style="display:block;">
                            <span class="badge-category">Informatique</span>
                            <img src="<?= BASE_URL ?>/assets/images/i3.jpg" class="card-img-top" alt="Laptop Lenovo">
                        </a>
                        <div class="card-body">
                            <a href="<?= BASE_URL ?>/objet/1" style="color:inherit;"><h5 class="card-title">Laptop Lenovo IdeaPad</h5></a>
                            <p class="card-text">Ordinateur portable en très bon état, idéal pour le travail et les études.</p>
                            <div class="user-info">
                                <span>👤</span>
                                <span>Karim B. — Alger</span>
                            </div>
                            <a href="<?= BASE_URL ?>/objet/1" class="btn btn-exchange">Proposer un échange</a>
                        </div>
                    </div>
                </div>

                <!-- Objet 2 - Moto -->
                <div class="col-md-4">
                    <div class="card object-card">
                        <a href="<?= BASE_URL ?>/objet/2" class="card-img-wrapper" style="display:block;">
                            <span class="badge-category">Véhicules</span>
                            <img src="<?= BASE_URL ?>/assets/images/i4.jpg" class="card-img-top" alt="BMW R1300 GS">
                        </a>
                        <div class="card-body">
                            <a href="<?= BASE_URL ?>/objet/2" style="color:inherit;"><h5 class="card-title">BMW R1300 GS Adventure</h5></a>
                            <p class="card-text">Moto trail en excellent état, parfaite pour les longues aventures sur route et hors-piste.</p>
                            <div class="user-info">
                                <span>👤</span>
                                <span>Yacine M. — Oran</span>
                            </div>
                            <a href="<?= BASE_URL ?>/objet/2" class="btn btn-exchange">Proposer un échange</a>
                        </div>
                    </div>
                </div>

                <!-- Objet 3 - Sac & Livre -->
                <div class="col-md-4">
                    <div class="card object-card">
                        <a href="<?= BASE_URL ?>/objet/3" class="card-img-wrapper" style="display:block;">
                            <span class="badge-category">Loisirs</span>
                            <img src="<?= BASE_URL ?>/assets/images/i5.avif" class="card-img-top" alt="Sac Quechua & Tolkien">
                        </a>
                        <div class="card-body">
                            <a href="<?= BASE_URL ?>/objet/3" style="color:inherit;"><h5 class="card-title">Sac Quechua + Le Seigneur des Anneaux</h5></a>
                            <p class="card-text">Sac à dos 20L randonnée et roman collector Tolkien, le pack parfait pour l'aventurier.</p>
                            <div class="user-info">
                                <span>👤</span>
                                <span>Amina D. — Constantine</span>
                            </div>
                            <a href="<?= BASE_URL ?>/objet/3" class="btn btn-exchange">Proposer un échange</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="#" class="btn-hero" style="background: var(--primary); color: #fff; text-decoration: none; padding: 12px 35px; border-radius: 50px; font-weight: 600;">
                    Voir tous les objets →
                </a>
            </div>
        </div>
    </section>

    <!-- ===== STATISTIQUES ===== -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <span class="stat-number">1 250+</span>
                        <span class="stat-label">Objets échangés</span>
                    </div>
                </div>
                <div class="col-md-3 col-6">

                </div>
                <div class="col-md-3 col-6">

                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <span class="stat-number">98%</span>
                        <span class="stat-label">Satisfaction</span>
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
                    <div class="social-links mt-3">
                        <a href="#">📘</a>
                        <a href="#">🐦</a>
                        <a href="#">📷</a>
                        <a href="#">💼</a>
                    </div>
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
                <p>&copy; 2026 ÉchangeTroc ETU003951 ETU004367 ETU003993  </p>
            </div>
        </div>
    </footer>

    <script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
