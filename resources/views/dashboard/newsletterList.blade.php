<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Newsletters envoyées - Hayba FM</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- @vite("resources/css/dashboard/newsletter.css") --}}

    <link rel="stylesheet" href="{{ asset('css/dashboard/newsletter.css') }}">
</head>
<body>
    
    <!-- Sidebar -->
    @include("dashboard.sidebar")

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navigation -->
        <div class="top-nav">
            <div class="d-flex align-items-center">
                <button class="mobile-menu-btn me-3" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="page-title">
                    <i class="fas fa-envelope"></i>
                    Liste deNewsletter
                </h1>
            </div>

            @include("dashboard.link")

        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Messages List Section -->
            <div class="messages-section fade-in">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="section-title">
                        <i class="fas fa-envelope-open-text"></i>
                        Messages Récents
                    </h3>
                    <span class="badge bg-primary">{{ $newlettersCount }} newsletters</span>
                </div>

                @forelse ($newsletters as $newsletter)

                    <div class="message-card fade-in" data-category="{{ $newsletter->category }}" 
                        data-full-content="{!! htmlentities($newsletter->content) !!}" data-author="{{ $newsletter->employe->user->nom ?? 'Équipe Hayba FM' }}">

                        <div class="message-header">

                            <div>
                                <div class="message-title">{{ $newsletter->title }}</div>
                                <div class="message-meta">
                                    <span><i class="fas fa-calendar-alt me-1"></i>{{ \Carbon\Carbon::parse($newsletter->send_date)->format('d/m/Y') }}</span>
                                    <span><i class="fas fa-clock me-1"></i>{{ \Carbon\Carbon::parse($newsletter->send_date)->format('H:i') }}</span>
                                    <span><i class="fas fa-user me-1"></i>{{ $newsletter->employe->user->nom ?? 'Équipe Hayba FM' }}</span>
                                </div>
                            </div>

                            @if($newsletter->send_date && \Carbon\Carbon::parse($newsletter->send_date)->isPast())
                                <span class="status-badge status-sent">Envoyé</span>
                            @else
                                <span class="status-badge status-pending">Prévu</span>
                            @endif
                        </div>

                        <div class="message-preview">
                            {!! Str::limit(strip_tags($newsletter->content), 250) !!}
                        </div>

                        <div class="message-actions">
                            <button href="" class="action-btn btn-view">
                                <i class="fas fa-eye"></i> Voir
                            </button>

                            <form action="{{ route('dashboard.newsletters.delete', ['newsletter' => $newsletter->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette newsletter ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn btn-delete">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </form>

                        </div>
                    </div>
                    
                @empty
                    <div class="alert alert-warning">Aucune newletter trouvée</div>
                @endforelse

            </div>
            <div class="d-flex justify-content-between align-items-center mt-4 pt-4 border-top">
                {{ $newsletters->links() }}
            </div>
        </div>
    </div>

    <div class="modal fade" id="newsletterModal" tabindex="-1" aria-labelledby="newsletterModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="newsletterModalLabel">
                        <i class="fas fa-envelope-open-text me-2"></i> Lecture de la newsletter
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div class="newsletter-details text-center">

                        <h2 id="modalTitle" class="mb-3"></h2>

                        <div class="text-muted mb-2">
                            <i class="fas fa-calendar-alt me-1"></i> <span id="modalDate"></span>
                            <i class="fas fa-user ms-3 me-1"></i> <span id="modalAuthor">Équipe Hayba FM</span>
                        </div>
                        <hr>
                        
                        <div id="modalContent" class="newsletter-content text-start" style="line-height: 1.8;"></div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <span class="text-muted">Catégorie : <strong id="modalCategory"></strong></span>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/xsec1m6agomkjknsjj243db2ngw6efbia80c0g83l416qykj/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

    {{-- @vite("resources/js/dashboard/newsletter.js") --}}

    <script src="{{ asset("js/dashboard/newsletter.js") }}"></script>

</body>
</html>