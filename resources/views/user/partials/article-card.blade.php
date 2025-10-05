<div class="card h-100 shadow-sm border-0">
    <img src="{{ asset('storage/'.$article->image) }}" 
         class="card-img-top" 
         alt="Actualité {{ $article->titre }}">

    <div class="card-body d-flex flex-column">
        <div class="mb-2">
            <span class="badge bg-primary me-1">{{ $article->categorieArticle->libelle }}</span>
            @if($article->type_article_id)
                <span class="badge bg-secondary">{{ ucfirst($article->typeArticle->libelle) }}</span>
            @endif
        </div>

        <h5 class="card-title fw-bold">{{ $article->titre }}</h5>
        <p class="card-text text-muted flex-grow-1">
            {!! \Illuminate\Support\Str::limit(strip_tags($article->description), 200, '...') !!}
        </p>


        @auth
            <a href="{{ route('user.actualites.show', $article->slug) }}" class="btn btn-sm btn-outline-primary mt-2">
                Lire la suite
            </a>
        @endauth
    </div>

    <div class="card-footer bg-white border-0 text-end">
        <small class="text-secondary">
            <i class="far fa-clock me-1"></i>
            {{ $article->created_at->format('d M Y à H:i') }}
        </small>
    </div>
</div>


{{-- @include('user.partials.article-modal', ['article' => $article]) --}}