<div class="modal fade" id="articleModal{{ $article->id }}" tabindex="-1" 
     aria-labelledby="articleModalLabel{{ $article->id }}" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="articleModalLabel{{ $article->id }}">
                    {{ $article->titre }}
                </h5>
                <button type="button" class="btn-close btn-close-white" 
                        data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            
            <div class="modal-body">
                <img src="{{ asset('storage/'.$article->image) }}" 
                            class="img-fluid rounded mb-3" 
                            alt="Image de {{ $article->titre }}" 
                            style="max-height: 400px; width: 100%; object-fit: cover; display: block; margin: 0 auto;">
                
                <div class="text-muted mb-2">
                    <i class="far fa-clock me-1"></i> {{ $article->created_at->format('d M Y à H:i') }}
                </div>
                
                <div class="article-content mb-4">
                    {{ \Illuminate\Support\Str::limit(strip_tags($article->description), 200, '...') }}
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
                
            </div>
            
            <div class="modal-footer">
                <span class="text-muted">
                    Catégorie : <strong>{{ $article->categorieArticle->libelle }}</strong>
                </span>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <a href="{{ route('user.actualites.show', $article->slug) }}" class="btn btn-primary mt-2">
                    Voir l’article complet
                </a>
            </div>
        </div>
    </div>
</div>
