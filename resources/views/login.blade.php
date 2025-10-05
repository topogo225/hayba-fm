<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Hayba FM</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- @vite("resources/css/login.css") --}}

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

    <div class="login-container">

        <div class="brand-section">
            <div class="brand-logo">
                <i class="fas fa-broadcast-tower"></i>
            </div>
            <h1 class="brand-title">Hayba FM</h1>
            <p class="brand-subtitle">Connectez-vous à chaîne de diffision</p>

            @if (session()->has('alert'))
                <x-alert type="{{ session('alert')['type'] }}">
                    {{ session('alert')['message'] }}
                </x-alert>
            @endif

        </div>

        <form class="login-form" id="loginForm" novalidate method="POST" action="{{ route("login.submit") }}">
            @csrf
            <div class="form-floating">
                <input type="email" name="email" class="form-control" id="email" placeholder="nom@exemple.com" value="{{ old('email') }}" required>
                <label for="email">Adresse email</label>
                @error("email")
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-floating password-field">
                <input type="password" name="password" class="form-control" id="password" placeholder="Mot de passe" required>
                <label for="password">Mot de passe</label>
                @error("password")
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-login" id="loginBtn">
                <span class="btn-text">
                    <i class="fas fa-sign-in-alt me-2"></i>
                    Se connecter
                </span>
                <div class="spinner"></div>
            </button>

            <div class="login-footer">
                <a href="{{ route('register') }}" class="footer-link">Vous n'avez pas de coompte ? inscrivez-vous</a>
            </div>

        </form>

    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>