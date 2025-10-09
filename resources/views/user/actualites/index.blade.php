<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualités - HAYBA FM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    {{-- local css --}}
    {{-- @vite("resources/css/user/actualites.css") --}}

    <link rel="stylesheet" href="{{ asset('css/user/actualites.css') }}">
</head>
<body>

    <!-- Loader -->
    @include("user.partials.loader")

    <!-- Popup Carousel -->
    @include("user.partials.popup")

    <!-- Social Media Fixed Buttons -->
    @include("user.partials.sociallink")

    <!-- Top Bar -->
    @include("user.partials.topbar")

    <!-- Navigation -->
    @include("user.partials.header")

    @include("user.partials.breaking")

    @include("user.partials.slider")

    <!-- Main Content -->
    <div class="container my-4">

        @if (session()->has('alert'))
            {{-- <x-alert type="{{ session('alert')['type'] }}">
                {{ session('alert')['message'] }}
            </x-alert> --}}

            <div class="alert alert-{{ session('alert')['type'] }}">
                {{ session('alert')['message'] }}
            </div>
        @endif

        <!-- Navigation Rubriques -->
        <div class="rubriques-nav">
            <ul class="rubriques-list">
                <li class="rubrique-item">
                    <a href="#" class="rubrique-link">
                        <i class="fas fa-users rubrique-icon"></i>
                        <span class="rubrique-name">Société</span>
                    </a>
                </li>
                <li class="rubrique-item">
                    <a href="#" class="rubrique-link">
                        <i class="fas fa-chart-line rubrique-icon"></i>
                        <span class="rubrique-name">Économie</span>
                    </a>
                </li>
                <li class="rubrique-item">
                    <a href="#" class="rubrique-link">
                        <i class="fas fa-theater-masks rubrique-icon"></i>
                        <span class="rubrique-name">Culture</span>
                    </a>
                </li>
                <li class="rubrique-item">
                    <a href="#" class="rubrique-link">
                        <i class="fas fa-globe-africa rubrique-icon"></i>
                        <span class="rubrique-name">Diaspora</span>
                    </a>
                </li>
                <li class="rubrique-item">
                    <a href="#" class="rubrique-link">
                        <i class="fas fa-gavel rubrique-icon"></i>
                        <span class="rubrique-name">Politique</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="row">
            <div class="col-lg-8">

                <div class="rubrique-content" id="societe">
                    @php
                        $categories = ['societe', 'politique', 'culture', 'economie', 'diaspora'];
                    @endphp

                    @foreach ($categories as $categorie)
                        <div class="row {{ $loop->first ? '' : 'mt-4' }}">
                            <div class="section-header">
                                <h2 class="section-title">{{ ucfirst($categorie) }}</h2>
                            </div>

                            @php
                                $categorieArticles = $articles->filter(fn($a) => $a->categorieArticle->libelle === $categorie);
                            @endphp

                            {{-- Affichage d'une pub --}}
                            @if($pubs->isNotEmpty())
                                @php
                                    $pub = $pubs->random(); // pub aléatoire depuis la base
                                @endphp
                                @include("user.partials.pub", ['pub' => $pub])
                            @else
                                {{-- Bloc pub par défaut --}}
                                <div class="advertisement mb-3">
                                    <h5>Publicité par défaut</h5>
                                    <p>Contenu de la pub par défaut</p>
                                    <img src="{{ asset('images/default-ad.jpg') }}" alt="Pub par défaut" class="img-fluid">
                                </div>
                            @endif

                            @forelse ($categorieArticles as $article)
                                <div class="col-md-6">
                                    @include('user.partials.article-card', ['article' => $article])
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="alert alert-warning">Aucun article de {{ $categorie }} trouvé</div>
                                </div>
                            @endforelse
                        </div>

                        @if (!$loop->last)
                            <br>
                        @endif
                    @endforeach



                </div>

                <div class="d-flex justify-content-center mt-5">
                    {{ $articles->links() }}
                </div>

                <br>

            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">

                <!-- Dernières vidéos YouTube -->
                <div class="sidebar-widget">

                    <h3 class="widget-title"><i class="fab fa-youtube"></i> Dernières vidéos YouTube</h3>
                    
                    @include("user.partials.youtubevideo")
 
                </div>

                <!-- Sondage -->
                @include("user.partials.sondage")

                <!-- Newsletter -->
                <div class="sidebar-widget">
                    <h3 class="widget-title"><i class="fas fa-newspaper"></i> Newsletter</h3>
                    <p class="small text-muted">Recevez chaque jour les principales actualités par email.</p>
                    @include("user.partials.newsletterform")
                </div>

                @include("user.partials.request")

            </div>

        </div>

        @include("user.partials.contribution")
        
    </div>

    <!-- Footer -->
    @include("user.partials.footer")

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    {{-- @vite('resources/js/user/actualites.js')
    @vite('resources/js/user/slider.js') --}}

    <script src="{{ asset('js/user/actualites.js') }}"></script>
    <script src="{{ asset('js/user/slider.js') }}"></script>
    
</body>
</html>