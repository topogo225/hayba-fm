<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Contactez nous - HAYBA FM</title>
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

    <div class="container">

        <section class="contact-section">
            <h2 class="section-title">Contactez-nous</h2>
            <div class="contact-grid">
                <div class="contact-info">
                    <h3>Nos Coordonnées</h3>
                    <p class="text-muted mb-4">N'hésitez pas à nous contacter pour toute question ou suggestion</p>
                    
                    <div class="contact-method">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Adresse</h4>
                            <p>Moroni<br>Comores</p>
                        </div>
                    </div>
                    
                    <div class="contact-method">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Téléphone</h4>
                            <p>+269 366 89 33<br></p>
                        </div>
                    </div>
                    
                    <div class="contact-method">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Email</h4>
                            <p>radiohayba@gmail.com</p>
                        </div>
                    </div>
                    
                    <div class="contact-method">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Horaires</h4>
                            <p>Lun - Sam: 8h30 - 19h00<br></p>
                        </div>
                    </div>
                </div>
                
                <div class="contact-form">
                    <h3>Envoyez-nous un message</h3>
                    <p class="text-muted mb-4">Nous vous répondrons dans les plus brefs délais</p>
                    
                    <form method="POST" action="{{ route('send-contact') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Votre nom *</label>
                                    <input type="text" name="nom" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Votre email *</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Sujet *</label>
                            <input type="text" name="sujet" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Message *</label>
                            <textarea name="message" class="form-control" rows="5" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Envoyer le message</button>
                    </form>

                    
                </div>
            </div>
        </section>

    </div>

    <!-- Footer -->
    @include("user.partials.footer")

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- @vite("resources/js/user/about.js") --}}

    <script src="{{ asset('js/user/about.js') }}"></script>
    
</body>
</html>