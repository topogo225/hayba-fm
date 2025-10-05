<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos & Contact - HAYBA FM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    
    {{-- @vite("resources/css/user/about.css") --}}

    <link rel="stylesheet" href="{{ asset('css/user/about.css') }}">
</head>
<body>
    <!-- Loader -->
    @include("user.partials.loader")

    <!-- Social Media Fixed Buttons -->
    @include("user.partials.sociallink")

    <!-- Popup Carousel -->
    @include("user.partials.popup")

    <!-- Top Bar -->
    @include("user.partials.topbar")

    <!-- Navigation -->
    @include("user.partials.header")

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">À propos de HAYBA FM</h1>
            <p class="hero-subtitle">Découvrez l'histoire, l'équipe et les valeurs de votre radio de référence en Côte d'Ivoire</p>
        </div>
    </section>

    @if (session()->has('alert'))
        <x-alert type="{{ session('alert')['type'] }}">
            {{ session('alert')['message'] }}
        </x-alert>
    @endif

    <!-- Main Content -->
    <div class="container">
        <!-- About Section -->
        <section class="about-section">
            <div class="about-content">
                <h2 class="section-title">Notre Histoire</h2>

                <p>Fondée en 2010, HAYBA FM est rapidement devenue une référence dans le paysage médiatique ivoirien. Notre radio s'est imposée comme un acteur majeur de l'information, de la culture et du divertissement en Côte d'Ivoire.</p>
                
                <p>Avec une équipe de journalistes passionnés et d'animateurs talentueux, nous nous engageons quotidiennement à vous offrir une programmation de qualité, alliant sérieux de l'information et convivialité des émissions.</p>
                
                <p>Notre mission : informer, éduquer et divertir notre audience avec professionnalisme et impartialité, tout en promouvant les richesses culturelles de notre pays.</p>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number">13+</div>
                        <div class="stat-label">Années d'expérience</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">500K+</div>
                        <div class="stat-label">Auditeurs mensuels</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">24h/24</div>
                        <div class="stat-label">Diffusion continue</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Émissions régulières</div>
                    </div>
                </div>

                <h3 class="section-title">Nos Valeurs</h3>
                <div class="row">
                    <div class="col-md-4">
                        <h4><i class="fas fa-check-circle text-success me-2"></i>Fiabilité</h4>
                        <p>Une information vérifiée et sourcée pour votre confiance</p>
                    </div>
                    <div class="col-md-4">
                        <h4><i class="fas fa-users text-primary me-2"></i>Proximité</h4>
                        <p>Au plus près de vos préoccupations et de votre quotidien</p>
                    </div>
                    <div class="col-md-4">
                        <h4><i class="fas fa-star text-warning me-2"></i>Excellence</h4>
                        <p>Une qualité de production et d'animation irréprochable</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section class="team-section">
            <h2 class="section-title">Notre Équipe</h2>

            <div class="team-grid">
                <div class="team-card">

                    <div class="card-media bg-light d-flex align-items-center justify-content-center" style="height: 200px; border-radius: 4px;">
                        <div class="text-center text-muted">
                            <i class="fas fa-user-edit fa-2x mb-2"></i><br>
                        </div>
                    </div>
                    
                    <div class="team-content">
                        <h3 class="team-name">NOM PRENOM</h3>
                        <div class="team-role">Directeur Général</div>
                        <p class="team-description">Fondateur de HAYBA FM, visionnaire passionné par les médias et l'innovation.</p>
                        {{-- <div class="team-social">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fas fa-envelope"></i></a>
                        </div> --}}
                    </div>
                </div>
                
                <div class="team-card">

                    <div class="card-media bg-light d-flex align-items-center justify-content-center" style="height: 200px; border-radius: 4px;">
                        <div class="text-center text-muted">
                            <i class="fas fa-user-edit fa-2x mb-2"></i><br>
                        </div>
                    </div>

                    <div class="team-content">
                        <h3 class="team-name">NOM PRENOM</h3>
                        <div class="team-role">Rédactrice en Chef</div>
                        <p class="team-description">Journaliste chevronnée, elle dirige notre rédaction avec rigueur et passion.</p>
                        {{-- <div class="team-social">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fas fa-envelope"></i></a>
                        </div> --}}
                    </div>
                </div>

                <div class="team-card">

                    <div class="card-media bg-light d-flex align-items-center justify-content-center" style="height: 200px; border-radius: 4px;">
                        <div class="text-center text-muted">
                            <i class="fas fa-user-edit fa-2x mb-2"></i><br>
                        </div>
                    </div>

                    <div class="team-content">
                        <h3 class="team-name">NOM PRENOM</h3>
                        <div class="team-role">Animateur Principal</div>
                        <p class="team-description">Voix emblématique de HAYBA FM, il anime le Grand Débat Matinal depuis 5 ans.</p>
                        {{-- <div class="team-social">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fas fa-envelope"></i></a>
                        </div> --}}
                    </div>
                </div>
            </div>

        </section>
        

        <!-- Map Section -->
        <section class="map-section">
            <h2 class="section-title">Notre Localisation</h2>
            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d244.18316256921128!2d43.253725663038324!3d-11.699327828529809!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1898fd412083ed95%3A0x5dcf75ccce4b34c0!2sHaYba%20Fm!5e0!3m2!1sfr!2sci!4v1759332387328!5m2!1sfr!2sci" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>
    </div>

    <!-- Footer -->
    @include("user.partials.footer")

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- @vite("resources/js/user/about.js") --}}

    <script src="{{ asset("js/user/about.js") }}"></script>

</body>
</html>