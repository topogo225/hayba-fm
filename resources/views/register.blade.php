<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - HAYBA FM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">

    {{-- @vite('resources/css/register.css') --}}

    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>
    <!-- Top Bar -->
    @include("user.partials.topbar")

    <!-- Navigation -->
    @include("user.partials.header")

    <!-- Signup Section -->
    <section class="signup-section">
        <div class="container">

            <div class="signup-container">
                <div class="signup-content">
                    <div class="signup-header">
                        <i class="fas fa-user-plus signup-icon"></i>
                        <h1 class="signup-title">Créer un compte</h1>
                        <p class="signup-subtitle">Rejoignez la communauté HAYBA FM</p>
                    </div>

                    @if($errors->any())
                        @foreach ($errors->all() as $error)
                            <div class="alert alert-danger">{{ $error }}</div>
                        @endforeach
                    @endif

                    <div class="signup-body">
                        <form id="signupForm" method="POST" action="{{ route('register.post') }}">
                            @csrf
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="firstName" class="form-label">Prénom</label>
                                    <input type="text" class="form-control" id="firstName" name="prenom" placeholder="Votre prénom" required>
                                </div>
                                <div class="form-group">
                                    <label for="lastName" class="form-label">Nom</label>
                                    <input type="text" class="form-control" id="lastName" name="nom" placeholder="Votre nom" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="email" class="form-label">Adresse email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="votre@email.com" required>
                            </div>
                            <div class="form-group">
                                <label for="genre" class="form-label">Genre</label>
                                <select name="genre" id="genre" class="form-control">
                                    <option value="">selectionner un genre</option>
                                    <option value="homme">Homme</option>
                                    <option value="femme">Femme</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="phone" class="form-label">Numéro de téléphone</label>
                                <input type="tel" class="form-control" id="phone" name="contact" placeholder="+225 00 00 00 00">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="password" class="form-label">Mot de passe</label>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Votre mot de passe" required>
                                </div>
                                <div class="form-group">
                                    <label for="confirmPassword" class="form-label">Confirmer le mot de passe</label>
                                    <input type="password" class="form-control" id="confirmPassword" name="password_confirmation" placeholder="Confirmer le mot de passe" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="birthdate" class="form-label">Date de naissance</label>
                                <input type="date" class="form-control" id="birthdate" name="date_naissance">
                            </div>
                            <div class="form-group">
                                <label for="birthdate" class="form-label">Localité</label>
                                <input type="text" class="form-control" id="birthdate" name="localite">
                            </div>
                            <div class="form-group">
                                <label for="profession" class="form-label">Profession</label>
                                <input type="text" class="form-control" id="profession" name="profession">
                            </div>
                            <button type="submit" class="btn-signup">Créer mon compte</button>
                        </form>
                        
                        <div class="login-link">
                            <p>Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a></p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Footer -->
    @include("user.partials.footer")

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>

        // Animation pour la navbar au scroll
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