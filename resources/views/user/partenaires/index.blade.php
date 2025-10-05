<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annonceurs & Partenaires - HAYBA FM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    {{-- local css --}}
    {{-- @vite("resources/css/user/partenaires.css") --}}

    <link rel="stylesheet" href="{{ asset('css/user/partenaires.css') }}">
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
            <h1 class="hero-title">Annonceurs & Partenaires</h1>
            <p class="hero-subtitle">Boostez votre visibilité avec HAYBA FM - La radio qui connecte avec votre audience</p>
        </div>
    </section>

    @if (session()->has('alert'))
        <x-alert type="{{ session('alert')['type'] }}">
            {{ session('alert')['message'] }}
        </x-alert>
    @endif

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number">500K+</div>
                        <div class="stat-label">Auditeurs Mensuels</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number">75%</div>
                        <div class="stat-label">Taux de Fidélisation</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number">98%</div>
                        <div class="stat-label">Couverture Nationale</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number">150+</div>
                        <div class="stat-label">Partenaires Satisfaits</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container">

        <!-- Contact Form Section -->
        <section class="contact-section">
            <h2 class="section-title">Demande de Devis & Contact</h2>

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <div class="alert danger">{{ $error }}</div>
                @endforeach                
            @endif
            
            <div class="contact-card">
                <div class="row">
                    <div class="col-lg-8">

                        <form id="commercialForm" method="POST" action="{{ route("send-devis") }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Nom de l'entreprise *</label>
                                        <input type="text" name="entreprise" class="form-control" required maxlength="255">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Votre nom *</label>
                                        <input type="text" name="nom" class="form-control" required maxlength="255">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Email *</label>
                                        <input type="email" name="email" class="form-control" required maxlength="255">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Téléphone *</label>
                                        <input type="tel" name="telephone" class="form-control" required maxlength="20">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Secteur d'activité *</label>
                                <select name="secteur" class="form-control" required>
                                    <option value="">Sélectionnez...</option>
                                    <option value="Commerce">Commerce</option>
                                    <option value="Services">Services</option>
                                    <option value="Industrie">Industrie</option>
                                    <option value="Technologie">Technologie</option>
                                    <option value="Santé">Santé</option>
                                    <option value="Éducation">Éducation</option>
                                    <option value="Autre">Autre</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Type d'offre souhaitée *</label>
                                <select name="offre" class="form-control" required>
                                    <option value="">Sélectionnez...</option>
                                    <option value="Spot radio classique">Spot radio classique</option>
                                    <option value="Sponsoring d'émission">Sponsoring d'émission</option>
                                    <option value="Campagne Digitale intégrée">Campagne Digitale intégrée</option>
                                    <option value="Pack Basic">Pack Basic</option>
                                    <option value="Pack Pro & entreprise">Pack Pro & entreprise</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Message complémentaire</label>
                                <textarea name="message" class="form-control" rows="4" placeholder="Décrivez vos besoins..." maxlength="2000"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Envoyer ma demande</button>
                        </form>

                    </div>
                    
                    <div class="col-lg-4">

                        <div class="bg-light p-4 rounded h-100">

                            <h4><i class="fas fa-info-circle text-primary me-2"></i>Informations commerciales</h4>
                            <p class="mt-3"><strong>Service Commercial:</strong><br>radiohayba@gmail.com</p>
                            <p><strong>Téléphone:</strong><br>+269 366 89 33</p>
                            <p><strong>Horaires:</strong><br>Lun - Ven: 8h30 - 19h00</p>
                            <p><strong>Réponse sous:</strong><br>24 heures maximum</p>

                        </div>

                    </div>

                </div>
            </div>
        </section>

        <!-- Advertising Spaces Section -->
        <section class="spaces-section">
            <h2 class="section-title">Encarts Publicitaires</h2>
            
            <div class="space-card">
                <div class="space-header">
                    <h3 class="space-title">Spot Radio Classique</h3>
                    <span class="space-badge">Populaire</span>
                </div>
                <p>Diffusion de vos spots publicitaires aux heures de grande écoute avec une large audience garantie.</p>
                
                <div class="space-features">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <strong>Durée:</strong> 30 secondes
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-broadcast-tower"></i>
                        </div>
                        <div>
                            <strong>Fréquence:</strong> 5x/jour
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <strong>Audience:</strong> 50K+ par diffusion
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <div>
                            <strong>Engagement:</strong> 1 mois minimum
                        </div>
                    </div>
                </div>
                
                {{-- <div class="price-tag">Demander un dévis</div> --}}
            </div>

            <div class="space-card">
                <div class="space-header">
                    <h3 class="space-title">Sponsoring d'Émission</h3>
                    <span class="space-badge">Exclusif</span>
                </div>
                <p>Associez votre marque à une émission phare de HAYBA FM et bénéficiez d'une visibilité premium.</p>
                
                <div class="space-features">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-microphone"></i>
                        </div>
                        <div>
                            <strong>Format:</strong> Mention du sponsor
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div>
                            <strong>Avantages:</strong> Interview exclusive
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div>
                            <strong>Impact:</strong> Audience qualifiée
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-gem"></i>
                        </div>
                        <div>
                            <strong>Positionnement:</strong> Premium
                        </div>
                    </div>
                </div>
                
                {{-- <div class="price-tag">Demander un dévis</div> --}}
            </div>

            <div class="space-card">
                <div class="space-header">
                    <h3 class="space-title">Campagne Digitale Intégrée</h3>
                    <span class="space-badge">Complet</span>
                </div>
                <p>Solution tout-en-un combinant radio, site web, réseaux sociaux et newsletter pour un impact maximum.</p>
                
                <div class="space-features">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div>
                            <strong>Support:</strong> Multi-canaux
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-analytics"></i>
                        </div>
                        <div>
                            <strong>Reporting:</strong> Détailé mensuel
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <div>
                            <strong>Ciblage:</strong> Personnalisé
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <div>
                            <strong>Résultats:</strong> Garantis
                        </div>
                    </div>
                </div>
                
                {{-- <div class="price-tag">Demander un dévis</div> --}}
            </div>
        </section>

        <!-- Media Offers Section -->
        <section class="offers-section">
            <h2 class="section-title">Offres Médias & Sponsoring</h2>
            
            <div class="offer-tabs">

                <!-- Pack Basic -->
                <div class="tab-pane fade show active" id="basic" role="tabpanel">
                    <div class="offer-card">
                        <h4 class="offer-title">Pack Basic - Idéal pour les petites entreprises</h4>
                        <ul class="offer-features">
                            <li><i class="fas fa-check"></i> Mention sponsorisée dans un article (1x/mois)</li>
                            <li><i class="fas fa-check"></i> Bannière publicitaire sur une page du site</li>
                            <li><i class="fas fa-check"></i> Partage sponsorisé sur un de nos réseaux sociaux (1x/mois)</li>
                            <li><i class="fas fa-check"></i> Logo dans la section "Nos partenaires"</li>
                            <li><i class="fas fa-check"></i> Rapport d'audience mensuel</li>
                        </ul>
                        {{-- <div class="price-tag">Demander un dévis</div> --}}
                    </div>
                </div>

                <!-- Pack Pro -->
                <div class="tab-pane fade show active" id="pro" role="tabpanel">
                    <div class="offer-card highlight">
                        <h4 class="offer-title">Pack Pro & Entreprise - Solution complète pour PME et sur mesure</h4>
                        <ul class="offer-features">
                            <li><i class="fas fa-check"></i> Article sponsorisé (1x/mois)</li>
                            <li><i class="fas fa-check"></i> Bannière premium sur 2 pages du site</li>
                            <li><i class="fas fa-check"></i> Campagne multi-format (bannière + vidéo courte)</li>
                            <li><i class="fas fa-check"></i> Insertion dans nos newsletter sponsorisée</li>
                            <li><i class="fas fa-check"></i> Partage sur réseaux sociaux (2x/mois)</li>
                            <li><i class="fas fa-check"></i> Statistiques de performance</li>
                            <li><i class="fas fa-check"></i> Placement publicitaire prioritaire sur tout nos médias</li>
                            <li><i class="fas fa-check"></i> Newsletter dédiée à la marque</li>
                            <li><i class="fas fa-check"></i> Campagne réseaux sociaux (posts + stories)</li>
                        </ul>
                        {{-- <div class="price-tag">Demander un dévis</div> --}}
                    </div>
                </div>

            </div>


        </section>

        <!-- Partners Section -->
        {{-- <section class="partners-section">
            <h2 class="section-title">Nos Partenaires</h2>
            <p class="text-muted mb-4">Ils nous font confiance pour leur visibilité médiatique</p>
            
            <div class="partners-grid">
                <div class="partner-card">
                    <div class="partner-logo">
                        <img src="https://via.placeholder.com/150x60/1a5d1a/ffffff?text=ENTREPRISE+A" alt="Partenaire 1">
                    </div>
                    <div class="partner-name">Entreprise A</div>
                    <div class="partner-category">Télécommunications</div>
                </div>
                
                <div class="partner-card">
                    <div class="partner-logo">
                        <img src="https://via.placeholder.com/150x60/e67e22/ffffff?text=ENTREPRISE+B" alt="Partenaire 2">
                    </div>
                    <div class="partner-name">Entreprise B</div>
                    <div class="partner-category">Banque & Finance</div>
                </div>
                
                <div class="partner-card">
                    <div class="partner-logo">
                        <img src="https://via.placeholder.com/150x60/3498db/ffffff?text=ENTREPRISE+C" alt="Partenaire 3">
                    </div>
                    <div class="partner-name">Entreprise C</div>
                    <div class="partner-category">Distribution</div>
                </div>
                
                <div class="partner-card">
                    <div class="partner-logo">
                        <img src="https://via.placeholder.com/150x60/2c3e50/ffffff?text=ENTREPRISE+D" alt="Partenaire 4">
                    </div>
                    <div class="partner-name">Entreprise D</div>
                    <div class="partner-category">Automobile</div>
                </div>
            </div>
        </section> --}}

        <section class="partners-section">
            <h2 class="section-title">Nos Partenaires</h2>
            <p class="text-muted mb-4">Ils nous font confiance pour leur visibilité médiatique</p>
            
            <div class="partners-grid">
                @forelse ($partenaires as $partenaire)
                    <div class="partner-card">
                        <div class="partner-logo">
                            <img 
                                src="{{ $partenaire->logo ? asset('storage/'.$partenaire->logo) : 'https://via.placeholder.com/150x60?text=LOGO+MANQUANT' }}" 
                                alt="{{ $partenaire->nom ?? 'Partenaire' }}"
                            >
                        </div>
                        <div class="partner-name">{{ $partenaire->nom ?? 'Nom non défini' }}</div>
                        <div class="partner-category">{{ $partenaire->secteur_activite ?? 'activité non définie' }}</div>
                    </div>
                @empty
                    {{-- Fallback si aucun partenaire en base --}}
                    @for ($i = 1; $i <= 4; $i++)
                        <div class="partner-card">
                            <div class="partner-logo">
                                <img src="https://via.placeholder.com/150x60/cccccc/ffffff?text=Partenaire+{{ $i }}" alt="Partenaire {{ $i }}">
                            </div>
                            <div class="partner-name">Partenaire {{ $i }}</div>
                            <div class="partner-category">Catégorie non définie</div>
                        </div>
                    @endfor
                @endforelse
            </div>
        </section>

        
    </div>

    <!-- Footer -->
    @include("user.partials.footer")

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    {{-- @vite("resources/js/user/partenaires.js") --}}

    <script src="{{ asset('js/user/partenaires.js') }}"></script>
</body>
</html>