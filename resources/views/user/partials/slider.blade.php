@php
    $heroArticles = $articles->take(4);
@endphp

<div class="hero-slider">
    @forelse($heroArticles as $index => $article)
        <div class="slide {{ $index === 0 ? 'active' : '' }}" 
             style="background-image: url('{{ asset('storage/'.$article->image) ?? 'https://via.placeholder.com/1350x600' }}');">
            <div class="slide-overlay"></div>
            <div class="slide-content">
                <span class="slide-badge">{{ $article->categorieArticle->libelle ?? 'Actualité' }}</span>
                <h2 class="slide-title">{{ $article->titre }}</h2>
                <p class="slide-excerpt">{{ Str::limit(strip_tags($article->description), 150) }}</p>
                <button class="btn btn-slide"
                        data-bs-toggle="modal"
                        data-bs-target="#articleModal{{ $article->id }}">
                    Lire la suite
                </button>
            </div>
        </div>
    @empty
        <div class="hero-slider">
            <div class="slide active" style="background-image: url('https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <span class="slide-badge">Qui sommes-nous ?</span>
                    <h2 class="slide-title">HAYBA FM - La voix des Comores</h2>
                    <p class="slide-excerpt">Votre station de radio comorienne qui vous accompagne au quotidien avec de la musique, des actualités et des émissions captivantes.</p>
                    <button class="btn btn-slide">En savoir plus</button>
                </div>
            </div>

            <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <span class="slide-badge">Nos programmes</span>
                    <h2 class="slide-title">Des émissions variées pour tous les goûts</h2>
                    <p class="slide-excerpt">Musique comorienne et internationale, débats, interviews, culture et divertissement. HAYBA FM vous propose une programmation riche et diversifiée.</p>
                    <button class="btn btn-slide">Voir les émissions</button>
                </div>
            </div>

            <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1478737270239-2f02b77fc618?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <span class="slide-badge">Écoutez-nous</span>
                    <h2 class="slide-title">HAYBA FM partout, à tout moment</h2>
                    <p class="slide-excerpt">Suivez-nous en direct sur notre site web, sur nos réseaux sociaux et bientôt sur notre application mobile.</p>
                    <button class="btn btn-slide">Écouter en direct</button>
                </div>
            </div>

            <div class="slide-controls">
                <button class="btn btn-sm btn-outline-light prev-slide">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="btn btn-sm btn-outline-light next-slide">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            
            <div class="slide-indicators">
                <div class="indicator active" data-slide="0"></div>
                <div class="indicator" data-slide="1"></div>
                <div class="indicator" data-slide="2"></div>
            </div>
        </div>
    @endforelse

    @if($heroArticles->count() > 1)
        <div class="slide-controls">
            <button class="btn btn-sm btn-outline-light prev-slide">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="btn btn-sm btn-outline-light next-slide">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <div class="slide-indicators">
            @foreach($heroArticles as $index => $article)
                <div class="indicator {{ $index === 0 ? 'active' : '' }}" data-slide="{{ $index }}"></div>
            @endforeach
        </div>
    @endif
</div>

@foreach($heroArticles as $article)
    @include('user.partials.article-modal', ['article' => $article])
@endforeach