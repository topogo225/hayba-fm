<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soutenir HAYBA FM - Faites un Don</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    
    {{-- local css --}}
    <link rel="stylesheet" href="{{ asset('css/user/dons.css') }}">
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

    <!-- Hero Section -->
    <section class="donation-hero">
        <div class="container">
            <h1>Soutenez HAYBA FM</h1>
            <p>Votre générosité nous permet de maintenir une programmation de qualité, indépendante et accessible à tous. Chaque don compte !</p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container my-4">
        <section class="why-donate">
            <div class="container">
                <h2 class="section-title">Pourquoi soutenir HAYBA FM ?</h2>
                
                <div class="reasons-grid">
                    <div class="reason-card">
                        <div class="reason-icon">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <h3 class="reason-title">Indépendance éditoriale</h3>
                        <p>Votre don nous permet de maintenir notre indépendance et de diffuser une information libre et objective.</p>
                    </div>
                    
                    <div class="reason-card">
                        <div class="reason-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="reason-title">Communauté engagée</h3>
                        <p>Rejoignez une communauté d'auditeurs engagés qui croient en la valeur d'une radio de qualité.</p>
                    </div>
                    
                    <div class="reason-card">
                        <div class="reason-icon">
                            <i class="fas fa-microphone-alt"></i>
                        </div>
                        <h3 class="reason-title">Contenu de qualité</h3>
                        <p>Votre soutien finance la production d'émissions de qualité, de reportages et d'enquêtes approfondies.</p>
                    </div>
                    
                    <div class="reason-card">
                        <div class="reason-icon">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <h3 class="reason-title">Durabilité</h3>
                        <p>Aidez-nous à assurer la pérennité de HAYBA FM pour les générations futures d'auditeurs.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Donation Options -->
        <section class="donation-section">
            
            <div class="section-header">
                <h2 class="section-title">Faire un don</h2>
            </div>


            <div class="custom-donation">
                <h3 class="custom-amount-title">Informations personnelles</h3>

                @if ($errors->any())

                    @foreach ($errors->all() as $error)
                        <div class="alert alert-danger">{{ $error }}</div>
                    @endforeach
                    
                @endif

                @if (session()->has('alert'))
                    <x-alert type="{{ session('alert')['type'] }}">
                        {{ session('alert')['message'] }}
                    </x-alert>
                @endif
                
                <form action="{{ route('user.dons.store') }}" method="post" class="donation-form">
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

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone" class="form-label">Numéro de téléphone</label>
                            <input type="tel" class="form-control" id="phone" name="telephone" placeholder="+225 00 00 00 00" required>
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">Adresse email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="votre@email.com" required>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label for="nationality" class="form-label">Nationalité</label>
                        <input type="text" class="form-control" id="nationality" name="nationalite" placeholder="Votre nationalité">
                    </div>
                
                    <div class="amount-section">

                        <h3 class="custom-amount-title">Montant du don</h3>
                        
                        <div class="amount-input-group">
                            <div class="amount-option">
                                <button type="button" class="amount-btn" data-amount="2000">2 000 FCFA</button>
                            </div>
                            <div class="amount-option">
                                <button type="button" class="amount-btn" data-amount="5000">5 000 FCFA</button>
                            </div>
                            <div class="amount-option">
                                <button type="button" class="amount-btn active" data-amount="10000">10 000 FCFA</button>
                            </div>
                            <div class="amount-option">
                                <button type="button" class="amount-btn" data-amount="20000">20 000 FCFA</button>
                            </div>
                        </div>

                        
                        <div class="custom-input">
                            <input type="number" id="customAmount" name="montant" placeholder="Autre montant" min="100">
                        </div>
                    </div>
                    
                    {{-- <div class="payment-methods">
                        <h4 class="payment-title">Méthode de paiement</h4>
                        <div class="payment-options">
                            <label class="payment-option payment-btn" for="mobileMoney">
                                <input type="radio" name="paymentMethod" id="mobileMoney" value="mobile" checked>
                                <div class="custom-radio"></div>
                                <i class="fas fa-mobile-alt payment-icon"></i>
                                <span>Mobile Money</span>
                            </label>
                            <label class="payment-option payment-btn" for="card">
                                <input type="radio" name="paymentMethod" id="card" value="card">
                                <div class="custom-radio"></div>
                                <i class="fas fa-credit-card payment-icon"></i>
                                <span>Carte bancaire</span>
                            </label>
                        </div>
                    </div> --}}
                    
                    <div id="cardPaymentInfo" class="card-payment-info" style="display: block;">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="country" class="form-label">Pays</label>
                                <input type="text" class="form-control" id="country" name="pays" placeholder="Votre pays">
                            </div>
                            <div class="form-group">
                                <label for="city" class="form-label">Ville</label>
                                <input type="text" class="form-control" id="city" name="ville" placeholder="Votre ville">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="address" class="form-label">Adresse</label>
                                <input type="text" class="form-control" id="address" name="adresse" placeholder="Votre adresse">
                            </div>
                            <div class="form-group">
                                <label for="code" class="form-label">Code postal</label>
                                <input type="text" class="form-control" id="code" name="code_postal" placeholder="Votre code postal">
                            </div>
                        </div>
                    </div>

                    <br>
                    
                    <button class="donate-btn" id="customDonateBtn">
                        <i class="fas fa-heart"></i> Faire un don
                    </button>

                </form>
                
            </div>
        </section>
        
    </div>

    @include ("user.partials.footer")

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('js/user/dons.js') }}"></script>
</body>
</html>