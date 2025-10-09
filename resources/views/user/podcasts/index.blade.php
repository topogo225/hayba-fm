<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @if (request()->routeIs('user.podcasts.audio'))
            Podcasts audios - HAYBA FM
            @else
            Podcasts vidéos - HAYBA FM
        @endif
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">

    {{-- @vite("resources/css/user/radios.css") --}}

    <link rel="stylesheet" href="{{ asset('css/user/radios.css') }}">
</head>
<body>

    <!-- Loader -->
    @include("user.partials.loader")

    <!-- Popup Carousel -->
    @include("user.partials.popup")

    <!-- Social Media Fixed Buttons -->
    @include("user.partials.sociallink")

    @include("user.partials.topbar")

    @include("user.partials.header")

    <!-- Main Content -->
    <div class="container my-4">
        <!-- Player en Direct -->
        <div class="live-player">
            <div class="live-badge">EN DIRECT</div>
                <div class="player-content">
                    <div class="player-info">
                        <h1 class="player-title">HAYBA FM - En Direct</h1>
                        <p class="player-subtitle">Écoutez la radio en streaming 24h/24</p>
                        
                        <div class="player-controls">
                            <button class="play-btn" id="playButton">
                                <i class="fas fa-play" id="playIconBtn"></i>
                            </button>
                            <div class="volume-control">
                                <i class="fas fa-volume-up"></i>
                                <input type="range" class="volume-slider" id="volumeSlider" min="0" max="100" value="80">
                            </div>
                            <div class="player-stats">
                                <div class="stat-item">
                                    <div class="stat-number" id="songTitle">-</div>
                                    <div class="stat-label">En cours</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="player-visual">
                    <div style="width: 200px; height: 120px; background: rgba(255,255,255,0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-music" style="font-size: 3rem; opacity: 0.7;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Audio invisible -->
        <audio id="liveRadio" src="https://cast4.asurahosting.com/proxy/life/stream" type="audio/mpeg"></audio>

        <!-- Grille des Programmes -->
        {{-- <div class="section-header">
            <h2 class="section-title">Grille des Programmes</h2>
        </div>

        <div class="programme-grid">

            <!-- Programme suivant -->
            <div class="programme-card">
                <div class="programme-header">
                    <div class="programme-time">11:00 - 13:00</div>
                    <h3 class="programme-title">Culture Live</h3>
                    <div class="programme-host">Avec Fatou Bamba</div>
                </div>
                <div class="programme-body">
                    <p class="programme-description">L'actualité culturelle, les sorties ciné, les expositions et interviews d'artistes.</p>
                    <div class="programme-meta">
                        <span><i class="far fa-clock me-1"></i> Dans 2h</span>
                        <span><i class="fas fa-microphone me-1"></i> En direct</span>
                    </div>
                </div>
            </div>

            <!-- Programme -->
            <div class="programme-card">
                <div class="programme-header">
                    <div class="programme-time">13:00 - 15:00</div>
                    <h3 class="programme-title">Hit Parade</h3>
                    <div class="programme-host">Avec DJ Arafat</div>
                </div>
                <div class="programme-body">
                    <p class="programme-description">Les meilleurs tubes du moment et les classiques qui ont marqué l'histoire.</p>
                    <div class="programme-meta">
                        <span><i class="far fa-clock me-1"></i> Dans 4h</span>
                        <span><i class="fas fa-music me-1"></i> Musical</span>
                    </div>
                </div>
            </div>
        </div> --}}

        <!-- podcasts par catégorie -->
        <div class="podcasts-section">

            <div class="container my-4">

                <div class="sidebar-widget">

                    <h4 class="mb-4 fw-bold">
                        @if($page === 'audioPodcasts')
                            <i class="fas fa-headphones-alt me-2 text-primary"></i> Podcasts audio
                        @elseif($page === 'videoPodcasts')
                            <i class="fas fa-video me-2 text-danger"></i> Podcasts vidéo
                        @endif
                    </h4>

                    <div class="row g-4">
                        @forelse ($podcasts as $podcast)
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 shadow-sm border-0">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="me-3 text-primary fs-4">
                                                @if($page === 'audioPodcasts')
                                                    <i class="fas fa-microphone-alt"></i>
                                                @else
                                                    <i class="fas fa-video"></i>
                                                @endif
                                            </div>
                                            <div class="flex-grow-1">
                                                <h5 class="card-title mb-1">
                                                    {!! Str::limit(strip_tags($podcast->titre), 30, '...') !!}
                                                </h5>
                                                @if($podcast->categorieMedia)
                                                    <span class="text-muted small">
                                                        <i class="fas fa-tag me-1"></i>{{ $podcast->categorieMedia->libelle }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        @if($page === 'audioPodcasts')
                                            <audio controls class="w-100 mb-3 rounded">
                                                <source src="{{ $podcast->url }}" type="audio/mpeg">
                                                Votre navigateur ne supporte pas l'audio.
                                            </audio>
                                        @else
                                            <div class="ratio ratio-16x9 mb-3">
                                                {{-- @php
                                                    $isYouTube = Str::contains($podcast->url, ['youtube.com', 'youtu.be']);
                                                    $embedUrl = $isYouTube
                                                        ? 'https://www.youtube.com/embed/' . Str::after($podcast->url, 'v=')
                                                        : $podcast->url;
                                                @endphp --}}

                                                @php
                                                    $isYouTube = Str::contains($podcast->url, ['youtube.com', 'youtu.be']);
                                                    $embedUrl = '';
                                                    $podcastId = '';
                                                    
                                                    if ($isYouTube) {
                                                        // Extraire l'ID YouTube selon le format de l'URL
                                                        if (Str::contains($podcast->url, 'youtu.be/')) {
                                                            // Format: https://youtu.be/VIDEO_ID
                                                            $podcastId = Str::afterLast($podcast->url, 'youtu.be/');
                                                            $podcastId = Str::before($podcastId, '?');
                                                        } elseif (Str::contains($video->url, 'youtube.com/watch')) {
                                                            // Format: https://www.youtube.com/watch?v=VIDEO_ID
                                                            parse_str(parse_url($podcast->url, PHP_URL_QUERY), $params);
                                                            $podcastId = $params['v'] ?? '';
                                                        } elseif (Str::contains($podcast->url, 'youtube.com/embed/')) {
                                                            // Format: https://www.youtube.com/embed/VIDEO_ID
                                                            $podcastId = Str::afterLast($video->url, 'embed/');
                                                            $podcastId = Str::before($podcastId, '?');
                                                        }
                                                        
                                                        $embedUrl = 'https://www.youtube.com/embed/' . $podcastId;
                                                    } else {
                                                        $embedUrl = $podcast->url;
                                                    }
                                                @endphp

                                                @if($isYouTube)
                                                    <iframe src="{{ $embedUrl }}" allowfullscreen></iframe>
                                                @else
                                                    <video controls class="w-100 rounded">
                                                        <source src="{{ $podcast->url }}" type="video/mp4">
                                                        Votre navigateur ne supporte pas la vidéo.
                                                    </video>
                                                @endif
                                            </div>
                                        @endif

                                        @if($podcast->description)
                                            <p class="text-muted small mb-3">
                                                {!! Str::limit(strip_tags($podcast->description), 100, '...') !!}
                                            </p>
                                        @endif

                                        <div class="mt-auto d-flex justify-content-between small text-muted">
                                            <span><i class="far fa-clock me-1"></i>{{ $podcast->created_at->diffForHumans() }}</span>
                                            @if($podcast->duree)
                                                <span><i class="fas fa-stopwatch me-1"></i>{{ $podcast->duree }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-warning text-center rounded-3 py-4">
                                    <i class="fas fa-podcast fa-2x text-primary mb-2"></i>
                                    <p class="fw-bold mb-1">Aucun podcast disponible</p>
                                    <small class="text-muted">Revenez bientôt pour découvrir nos émissions</small>
                                </div>
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>


        </div>
        
    </div>

    <!-- Footer -->
    @include('user.partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    {{-- @vite("resources/js/user/radios.js") --}}

    <script src="{{ asset('js/user/radios.js') }}"></script>

</body>
</html>