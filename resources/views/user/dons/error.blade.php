<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Échec de Paiement - HAYBA FM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/user/error.css') }}">
</head>
<body>

    <!-- Loader -->
    @include("user.partials.loader")

    <!-- Top Bar -->
    @include("user.partials.topbar")

    <!-- Social Media Fixed Buttons -->
    @include("user.partials.sociallink")

    <!-- Navigation -->
    @include("user.partials.header")

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-radio"></i>HAYBA FM
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Actualités</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Vidéos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Podcasts</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Émissions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">À propos</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Payment Failure Section -->
    <section class="payment-failure-section">
        <div class="container">
            <div class="payment-failure-card">
                <div class="payment-failure-icon">
                    <i class="fas fa-times-circle"></i>
                </div>
                <h1 class="payment-failure-title">Paiement Échoué</h1>
                <p class="payment-failure-subtitle">Votre transaction n'a pas pu être traitée. Veuillez réessayer.</p>
                
                <div class="payment-details">
                    <div class="detail-row">
                        <span class="detail-label">Référence de transaction :</span>
                        <span class="detail-value">{{ $don->transaction_id }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">nom :</span>
                        <span class="detail-value">{{ $don->nom }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Prenom :</span>
                        <span class="detail-value">{{ $don->prenom }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Date de tentative :</span>
                        <span class="detail-value">{{ $don->created_at->diffForHuman() }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Montant :</span>
                        <span class="detail-value">{{ $don->montant }}</span>
                    </div>
                </div>
                
                <p class="mb-4">Aucun montant n'a été débité de votre compte. Vous pouvez réessayer avec la même méthode ou choisir un autre mode de paiement.</p>
                
                <div class="action-buttons mt-4">
                    <a href="{{ route('user.dons') }}" class="btn btn-retry-payment" id="retryPaymentBtn">
                        <i class="fas fa-redo"></i> Réessayer le paiement
                    </a>
                </div>
            </div>
        </div>
    </section>

    @include ("user.partials.footer")

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>

        // Gestion du loader
        window.addEventListener('load', function() {
            let progress = 0;
            const progressBar = document.getElementById('loadingProgress');
            const loader = document.getElementById('loader');
            
            const interval = setInterval(() => {
                progress += 5;
                progressBar.style.width = progress + '%';
                
                if (progress >= 100) {
                    clearInterval(interval);
                    setTimeout(() => {
                        loader.style.opacity = '0';
                        setTimeout(() => {
                            loader.style.display = 'none';
                        }, 500);
                    }, 200);
                }
            }, 30);
        });

        // Gestion de la navbar au scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>