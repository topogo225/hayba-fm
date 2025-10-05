<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HAYBA FM - Plateforme numérique intégrée</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    
    {{-- local csss --}}
    {{-- @vite("resources/css/user/index.css") --}}

    <link rel="stylesheet" href="{{ asset('css/user/index.css') }}">

</head>
<body>

    <!-- Loader -->
    @include("user.partials.loader")

    <!-- Popup Carousel -->
    @include("user.partials.popup")

    <!-- Top Bar -->
    @include("user.partials.topbar")

    <!-- Navigation -->
    @include("user.partials.header")

    <!-- Social Media Fixed Buttons -->
    @include("user.partials.sociallink")
    
    <!-- Radio Player -->
    <div class="container my-5">
        <div class="section-header d-flex justify-content-between align-items-center mb-3">
            <h2 class="section-title">Radio en direct</h2>
            <div class="radio-status d-flex align-items-center">
                <span class="status-indicator live animate-pulse"></span>
                <span class="status-text fw-bold text-danger">En direct</span>
            </div>
        </div>

        <div class="radio-player-card p-4 shadow-lg rounded-4 bg-dark text-white">
            <div class="radio-header d-flex align-items-center mb-4">
                <div class="radio-icon me-3 animate-spin-slow text-warning">
                    <i class="fas fa-broadcast-tower fa-2x"></i>
                </div>
                <div class="radio-info">
                    <h3 class="radio-title fw-bold">HAYBA FM</h3>
                    <p class="radio-frequency mb-0 text-light">98.5 MHz • Comores</p>
                </div>
            </div>

            <div class="radio-controls d-flex justify-content-between align-items-center">
                <div class="main-controls d-flex align-items-center gap-3">
                    <button class="control-btn play-pause-btn btn btn-warning btn-lg rounded-circle shadow" id="playBtn">
                        <i class="fas fa-play" id="playIcon"></i>
                    </button>
                    <div class="track-info">
                        <div class="now-playing-label text-uppercase small opacity-75" id="nowPlaying">En direct:</div>
                        <div class="current-track fw-bold" id="trackTitle">Émission spéciale - Musiques du monde</div>
                        <div class="track-progress mt-2 rounded" style="height:6px; background: rgba(255,255,255,0.3);">
                            <div class="progress-fill rounded" id="progressFill" style="width: 40%; background: #ffeb3b; transition: width 0.3s;"></div>
                        </div>
                    </div>
                </div>

                <div class="secondary-controls d-flex align-items-center gap-2">
                    <div class="volume-control d-flex align-items-center gap-2">
                        <button class="control-btn volume-btn btn btn-warning rounded-circle shadow">
                            <i class="fas fa-volume-up" id="volumeIcon"></i>
                        </button>
                        <input type="range" class="volume-slider" id="volumeControl" min="0" max="100" value="70">
                    </div>
                </div>
            </div>
        </div>
    </div>


    @include("user.partials.breaking")
    
    <!-- Hero Slider -->
    @include("user.partials.slider")

    @if (session()->has('alert'))
        <x-alert type="{{ session('alert')['type'] }}">
            {{ session('alert')['message'] }}
        </x-alert>
    @endif

    <!-- Main Content -->
    <div class="container my-4">

        <!-- Podcasts -->
        <div class="sidebar-widget">
            <h3 class="widget-title mb-4"><i class="fas fa-podcast me-2"></i> Podcasts</h3>

            <div class="podcast-list d-flex flex-wrap gap-3">
                @forelse ($podcasts as $podcast)
                    <div class="podcast-card flex-fill" style="min-width: 250px; max-width: 300px;">
                        <div class="podcast-header d-flex align-items-center mb-2">
                            <div class="podcast-icon me-2 text-primary">
                                <i class="fas fa-microphone-alt fa-lg"></i>
                            </div>
                            <div class="podcast-info flex-grow-1">
                                <h5 class="podcast-title mb-1">
                                    {!! Str::limit(strip_tags($podcast->titre), 15, '...') !!}
                                </h5>
                                @if($podcast->categorieMedia)
                                    <span class="podcast-category text-muted small">
                                        <i class="fas fa-tag me-1"></i>{{ $podcast->categorieMedia->libelle }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="podcast-player mb-2">
                            <audio controls class="custom-audio-player w-100">
                                <source src="{{ $podcast->url }}" type="audio/mpeg">
                                Votre navigateur ne supporte pas l'audio.
                            </audio>
                        </div>

                        @if($podcast->description)
                            <p class="podcast-description text-muted small mb-2">
                                {!! Str::limit(strip_tags($podcast->description), 80, '...') !!}
                            </p>
                        @endif

                        <div class="podcast-meta d-flex justify-content-between small text-muted">
                            <span><i class="far fa-clock me-1"></i>{{ $podcast->created_at->diffForHumans() }}</span>
                            @if($podcast->duree)
                                <span><i class="fas fa-headphones me-1"></i>{{ $podcast->duree }}</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-state text-center p-4 border rounded-4 bg-light w-100">
                        <div class="empty-icon mb-2 text-primary fs-2">
                            <i class="fas fa-podcast"></i>
                        </div>
                        <p class="empty-text mb-1 fw-bold">Aucun podcast disponible pour le moment</p>
                        <small class="text-muted">Revenez bientôt pour découvrir nos émissions</small>
                    </div>
                @endforelse
            </div>

            <a href="{{ route('user.podcasts.audio') }}" class="btn btn-primary w-100 mt-3 d-flex justify-content-center align-items-center">
                Voir tous les podcasts <i class="fas fa-arrow-right ms-2"></i>
            </a>
            
        </div>


        <!-- Audio invisible -->
        <audio id="radioAudio" src="https://cast4.asurahosting.com/proxy/life/stream" type="audio/mpeg"></audio>

        @include("user.partials.pub")

        <!-- Content Sections -->
        <div class="row">
            <!-- Dernières actualités -->
            <div class="col-lg-8">
                <div class="section-header">
                    <h2 class="section-title">Dernières actualités</h2>
                    <a href="{{ route('user.actualites') }}" class="view-all">Voir tout <i class="fas fa-arrow-right ms-1"></i></a>
                </div>

                <div class="row">

                    <div class="row g-4">
                        <div class="row g-4">
                            @forelse ($articles as $article)
                                <div class="col-md-6">
                                    <div class="card h-100 shadow-sm border-0">
                                        <img src="{{ asset('storage/'.$article->image) }}" 
                                            class="card-img-top" 
                                            alt="Actualité {{ $article->titre }}">

                                        <div class="card-body d-flex flex-column">
                                            <span class="badge bg-primary mb-2">{{ $article->categorieArticle->libelle }}</span>
                                            <h5 class="card-title fw-bold">{{ $article->titre }}</h5>
                                            <p class="card-text text-muted flex-grow-1">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($article->description), 150, '...') }}
                                            </p>

                                            @auth
                                                @if (auth()->id())
                                                    <button class="btn btn-sm btn-outline-primary mt-2"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#articleModal{{ $article->id }}">
                                                        Lire la suite
                                                    </button>
                                                @endif
                                            @endauth
                                            
                                        </div>

                                        <div class="card-footer bg-white border-0 text-end">
                                            <small class="text-secondary">
                                                <i class="far fa-clock me-1"></i>
                                                {{ $article->created_at->format('d M Y à H:i') }}
                                            </small>
                                        </div>
                                    </div>
                                </div>

                            @empty
                                <div class="col-12">
                                    <div class="alert alert-warning">Aucun article trouvé</div>
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>

                {{-- @foreach ($articles as $article)
                    <div class="modal fade" id="articleModal{{ $article->id }}" tabindex="-1" aria-labelledby="articleModalLabel{{ $article->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold" id="articleModalLabel{{ $article->id }}">
                                        {{ $article->titre }}
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                </div>
                                <div class="modal-body text-center">
                                    @if($article->image)
                                        <img src="{{ asset('storage/'.$article->image) }}" 
                                            class="img-fluid rounded mb-3" 
                                            alt="Image de {{ $article->titre }}" 
                                            style="max-height: 400px; width: auto; display: block; margin: 0 auto;">
                                    @endif
                                    <span class="badge bg-primary mb-3">{{ $article->categorieArticle->libelle }}</span>
                                    <div class="article-full-description text-start">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($article->description), 150, '...') }}
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <small class="text-secondary">
                                        <i class="far fa-clock me-1"></i> 
                                        Publié le {{ $article->created_at->format('d M Y à H:i') }}
                                    </small>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach --}}

                <!-- vidéos -->
                <div class="section-header mt-5">
                    <h2 class="section-title">Nos vidéos</h2>
                    <a href="#" class="view-all">Voir tout <i class="fas fa-arrow-right ms-1"></i></a>
                </div>

                <div class="row">
                    @forelse ($videos as $video)
                        <div class="col-md-4">
                            <div class="card">
                                <div class="position-relative">
                                    @php
                                        $isYouTube = Str::contains($video->url, ['youtube.com', 'youtu.be']);
                                        $embedUrl = $isYouTube
                                            ? 'https://www.youtube.com/embed/' . Str::after($video->url, 'v=')
                                            : $video->url;
                                    @endphp

                                    @if($isYouTube)
                                        <iframe src="{{ $embedUrl }}" frameborder="0" allowfullscreen
                                                style="width:100%; height:200px; border-radius:8px;"></iframe>
                                    @else
                                        <video controls style="width:100%; height:200px; border-radius:8px;">
                                            <source src="{{ $video->url }}" type="video/mp4">
                                            Votre navigateur ne supporte pas la lecture vidéo.
                                        </video>
                                    @endif
                                </div>

                                <div class="card-body">
                                    <h5 class="card-title">{{ Str::limit(strip_tags($video->titre), 150, '...') }}</h5>
                                    <p class="card-text">
                                        {!! Str::limit(strip_tags($video->description), 150, '...') !!}
                                    </p>
                                    <div class="card-meta mb-2">
                                        <span><i class="far fa-clock me-1"></i>{{ $video->created_at->diffForHumans() }}</span>
                                    </div>

                                    <button class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#videoModal{{ $video->id }}">
                                        Voir en détail
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-warning">Aucune vidéo trouvée</div>
                    @endforelse

                        
                </div>

                @foreach ($videos as $video)
                    @php
                        $isYouTube = Str::contains($video->url, ['youtube.com', 'youtu.be']);
                        $embedUrl = $isYouTube
                            ? 'https://www.youtube.com/embed/' . Str::after($video->url, 'v=')
                            : $video->url;
                    @endphp

                    <div class="modal fade" id="videoModal{{ $video->id }}" tabindex="-1" aria-labelledby="videoModalLabel{{ $video->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold" id="videoModalLabel{{ $video->id }}">
                                        {{ $video->titre }}
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                </div>
                                <div class="modal-body">
                                    @if($isYouTube)
                                        <iframe src="{{ $embedUrl }}" frameborder="0" allowfullscreen
                                                style="width:100%; height:400px; border-radius:10px;"></iframe>
                                    @else
                                        <video controls style="width:100%; height:400px; border-radius:10px;">
                                            <source src="{{ $video->url }}" type="video/mp4">
                                            Votre navigateur ne supporte pas la lecture vidéo.
                                        </video>
                                    @endif

                                    <hr>
                                    <p class="mt-3">{!! $video->description !!}</p>
                                </div>
                                <div class="modal-footer">
                                    <small class="text-muted">
                                        <i class="far fa-clock me-1"></i>
                                        Publié {{ $video->created_at->format('d M Y à H:i') }}
                                    </small>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach


            </div>

            <div class="col-lg-4">
                <div class="sidebar-widget">
                    <h3 class="widget-title"><i class="fab fa-youtube"></i> Dernières vidéos YouTube</h3>
                    <div id="youtube-videos-container">
                        @include("user.partials.youtubevideo")
                    </div>
                    <a href="https://www.youtube.com/@HaYbaJumla" target="_blank" class="btn btn-card w-100 mt-3">Voir plus sur YouTube</a>
                </div>

                <div class="sidebar-widget">
                    <h3 class="widget-title"><i class="fab fa-tiktok"></i> Dernières vidéos TikTok</h3>
                    <div id="tiktok-videos-container">
                        <div class="text-center py-3">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Chargement des vidéos...</span>
                            </div>
                        </div>
                    </div>
                    <a href="#" class="btn btn-card w-100 mt-3">Voir plus sur TikTok</a>
                </div>

                <div class="sidebar-widget">
                    <h3 class="widget-title"><i class="fas fa-newspaper"></i> Newsletter</h3>
                    <p>Recevez automatiquement nos actualités et contenus exclusifs directement dans votre boîte mail.</p>
                    @include("user.partials.newsletterform")
                </div>

                @include("user.partials.request")

            </div>

        </div>

        @include("user.partials.pub")
        @include("user.partials.contribution")

    </div>

    @include("user.partials.footer")

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    {{-- @vite('resources/js/user/index.js')
    @vite('resources/js/user/slider.js') --}}

    <script src="{{ asset('js/user/index.js') }}"></script>
    <script src="{{ asset('js/user/slider.js') }}"></script>
    
</body>
</html>