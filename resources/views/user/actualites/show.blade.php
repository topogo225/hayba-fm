<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Article - Réforme scolaire : Les nouveaux programmes dévoilés | HAYBA FM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    
    {{-- @vite("resources/css/user/show.css") --}}

    <link rel="stylesheet" href="{{ asset('css/user/show.css') }}">
</head>
<body>

    <!-- Loader -->
    @include("user.partials.loader")

    <!-- Social Media Fixed Buttons -->
    @include("user.partials.sociallink")

    <!-- Top Bar -->
    @include("user.partials.topbar")

    <!-- Navigation -->
    @include("user.partials.header")

    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">HAYBA FM</h1>
            <p class="hero-subtitle">
                {{ $article->titre }}
            </p>
            <a href="{{ route('user.actualites') }}">Retour <i class="fa fa-arrow-left"></i></a>
        </div>
    </section>

    @if (session()->has('alert'))
        <x-alert type="{{ session('alert')['type'] }}">
            {{ session('alert')['message'] }}
        </x-alert>
    @endif

    <!-- Main Content -->
    <div class="container my-4">

        <div class="row">
            <div class="col-lg-8">
                {{-- @dd($article) --}}
                <div class="article-container">

                    <div class="article-meta">
                        <div class="article-date">
                            <i class="far fa-clock"></i> Publié le {{ $article->created_at->format('d F Y à H:i') }}
                        </div>
                        <div class="article-views">
                            <i class="fa-solid fa-layer-group"></i> {{ $article->categorieArticle->libelle }}
                            &nbsp; &nbsp; &nbsp;
                            @if($article->type_article_id)
                                <span class="badge bg-secondary">{{ ucfirst($article->typeArticle->libelle) }}</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="article-content">
                        <h1 class="article-title">{{ $article->titre }}</h1>

                        <div class="text-center">
                            <img src="{{ asset('storage/'.$article->image) }}" 
                                class="img-fluid w-100 mb-3" 
                                alt="{{ $article->titre }}">
                        </div>


                        @if($article->subtitle)
                            <p class="article-subtitle">{{ $article->subtitle }}</p>
                        @endif
                        
                        <div class="article-body">
                            {!! $article->description !!}
                        </div>
                    </div>
                    
                    <div class="article-footer">
                        <div class="article-share">
                            <span class="share-text">Partager :</span>
                            <div class="share-icons">
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" class="share-icon facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($article->titre) }}" target="_blank" class="share-icon twitter">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(request()->fullUrl()) }}" target="_blank" class="share-icon linkedin">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a href="https://wa.me/?text={{ urlencode($article->titre . ' ' . request()->fullUrl()) }}" target="_blank" class="share-icon whatsapp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="related-articles">
                    <div class="section-header">
                        <h2 class="section-title">Commentaires</h2>
                    </div>

                    {{-- Formulaire de commentaire --}}
                    @if (auth()->id())
                        <div class="comment-form mt-4">
                            <h6 class="fw-bold">Laissez un commentaire</h6>
                            <form action="{{ route('user.comments') }}" method="POST">
                                @csrf
                                <input type="hidden" name="article_id" value="{{ $article->id }}">
                                
                                <div class="mb-3">
                                    <textarea class="form-control" rows="3" 
                                            placeholder="Votre commentaire..." name="comment" required></textarea>
                                </div>
                                
                                <div class="text-end">
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        <i class="fas fa-paper-plane me-1"></i> Envoyer
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif

                    {{-- @dd($articleInteraction) --}}
                    @forelse ($articleInteractions as $articleInteraction)
                        <div class="list-group list-group-flush">

                            <div class="list-group-item list-group-item-action">
                                <div class="card">
                                    <div class="card-body">
                                        <span class="card-badge">ajouté par : {{ $articleInteraction->client->user->nom . " " . $articleInteraction->client->user->prenom }}</span>
                                        <p class="card-text">
                                            {{ $articleInteraction->contenu }}
                                        </p>
                                        <div class="card-meta">
                                            <span>
                                                <i class="far fa-clock me-1"></i>
                                                {{ $articleInteraction->created_at->diffForHumans() }}
                                            </span>
                                            @if (auth()->check() && auth()->user()->client && $articleInteraction->client_id === auth()->user()->client->id)
                                                <form action="{{ route('user.comments.delete', ['comment' => $articleInteraction->id]) }}" method="POST" onsubmit="return confirm('Voulez-vous supprimer ce commentaire ?')">
                                                    @method("DELETE")
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        Supprimer
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    @empty
                        <div class="alert warning">Aucun commentaire trouvé.</div>
                    @endforelse
                    
                </div>
                
                {{-- <div class="related-articles mt-5">

                    <div class="section-header d-flex justify-content-between align-items-center">
                        <h2 class="section-title">Articles similaires</h2>
                        <a href="{{ route('user.actualites') }}" class="view-all">Retour <i class="fas fa-arrow-left ms-1"></i></a>
                    </div>

                    <div class="row">
                        @foreach($similaires as $article)
                            <a href="{{ route('user.actualites.show', $article->slug) }}" class="col-md-6 mb-4" style="text-decoration: none">
                                <div class="card h-100 shadow-sm border-0">
                                    <img src="{{ asset('storage/' . $article->image) }}" class="card-img-top" alt="{{ $article->titre }}">
                                    <div class="card-body">
                                        <span class="card-badge">{{ $article->categorieArticle->libelle }}</span>
                                        <h5 class="card-title">{{ $article->titre }}</h5>
                                        <p class="card-text">{{ Str::limit(strip_tags($article->description), 120, '...') }}</p>
                                        <div class="card-meta d-flex justify-content-between text-muted mt-3">
                                            <span><i class="far fa-clock me-1"></i> {{ $article->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                    
                </div> --}}

            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                
                <div class="sidebar-widget">

                    <h3 class="widget-title"><i class="fas fa-bookmark"></i>Article similaire : {{ $article->categorieArticle->libelle }}</h3>
                    <div class="list-group list-group-flush">

                        @forelse($similaires as $article)
                            <a href="{{ route('user.actualites.show', $article->slug) }}" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ $article->titre }}</h6>
                                    <small>{{ $article->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-1 small text-muted">
                                    {!! Str::limit(strip_tags($article->description), 150, '...') !!}
                                </p>
                            </a>
                            @empty
                            <div class="alert alert-warning">Aucun Article Similaire trouvé</div>
                        @endforelse

                    </div>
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

    <!-- Footer -->
    @include("user.partials.footer")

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