<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HAYBA FM - Recherche</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    @vite('resources/css/user/search.css')
</head>
<body>

    @include("user.partials.loader")

    @include("user.partials.topbar")

    @include("user.partials.header")

    @include("user.partials.sociallink")

    @if (session()->has('alert'))
        <x-alert type="{{ session('alert')['type'] }}">
            {{ session('alert')['message'] }}
        </x-alert>
    @endif

    <section class="search-section">
        <div class="container">
            <div class="search-container">
                <h1 class="search-title">Recherchez dans notre contenu</h1>
                <p class="search-subtitle">Trouvez rapidement les articles, vidéos, podcasts et émissions qui vous intéressent</p>
                
                <form method="GET" action="{{ route('user.search') }}" class="search-form">
                    <input type="text" name="q" value="{{ old('q', $query) }}" class="search-input" placeholder="Que recherchez-vous ?">
                    <button type="submit" class="search-btn">
                        <i class="fas fa-search me-1"></i> Rechercher
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section class="results-section">
        <div class="container">

            <div class="results-header">
                <div>
                    <h2 class="results-title">Résultats de recherche</h2>
                    <div class="results-count" id="resultsCount">{{ $articles->total() }} résultat(s) trouvé(s)</div>
                </div>
            </div>

            @if ($articles->count())

                <div class="row">

                    @foreach ($articles as $article)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card">
                                <img src="{{ asset('storage/'.$article->image) }}" class="card-img-top" alt="{{ $article->titre }}">
                                <div class="card-body">
                                    <span class="card-badge">{{ $article->titre }}</span>
                                    <h5 class="card-title">{{ $article->subtitle }}</h5>
                                    <p class="card-text">{!! Str::limit($article->description, 200, '...') !!}</p>
                                    <div class="card-meta">
                                        <span><i class="far fa-clock me-1"></i> {{ $article->created_at->diffForHumans() }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="badge bg-light text-dark">
                                            <i class="${typeIcon} me-1"></i> {{ $article->typeArticle->libelle }}
                                        </span>
                                        <a href="{{ route('user.actualites.show', $article->slug) }}" class="btn btn-primary">Lire l'article</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{ $articles->links() }}

            @endif
            
        </div>
    </section>

    @include("user.partials.footer")

    @vite('resources/js/user/search.js')
    
</body>
</html>