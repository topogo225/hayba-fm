<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement Réussi - HAYBA FM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset("css/user/success.css") }}">
</head>
<body>

    <!-- Loader -->
    @include("user.partials.loader")

    <!-- Top Bar -->
    @include("user.partials.topbar")

    <!-- Navigation -->
    @include("user.partials.header")

    <!-- Success Section -->
    <section class="success-section">
        <div class="container">
            <div class="success-card">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h1 class="success-title">Paiement Réussi !</h1>
                <p class="success-subtitle">Merci pour votre dons. Votre transaction a été traitée avec succès.</p>
                
                <div class="success-details">
                    <div class="detail-row">
                        <span class="detail-label">Référence de commande :</span>
                        <span class="detail-value">{{ $don->transaction_id }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Nom :</span>
                        <span class="detail-value">{{ $don->nom }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Prenom :</span>
                        <span class="detail-value">{{ $don->prenom }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Montant payé :</span>
                        <span class="detail-value">{{ number_format($don->montant, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Date de paiement :</span>
                        <span class="detail-value">{{ $don->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                
                <p class="mb-4">Un email de confirmation a été envoyé à votre adresse avec tous les détails de votre commande.</p>
                
                <div class="action-buttons mt-4">
                    <a href="{{ route('user.dons') }}" class="btn btn-outline-success">
                        <i class="fas fa-home"></i> Retour
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    @include ("user.partials.footer")

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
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