<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Création Newsletter - Hayba FM</title>
    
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
                    Création Newsletter
                </h1>
            </div>

            @include("dashboard.link")

        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            
            <!-- Newsletter Creation Form -->
            <div class="form-section fade-in">
                <h3 class="section-title">
                    <i class="fas fa-plus-circle"></i>
                    Créer une Nouvelle Newsletter
                </h3>
                <p class="section-description">Composez votre newsletter en remplissant les informations ci-dessous et en rédigeant votre contenu.</p>

                <form id="newsletterForm" method="POST" action="{{ route('dashboard.newsletters.store') }}" enctype="multipart/form-data">

                    @csrf

                    @if (session()->has('alert'))
                        <x-alert type="{{ session('alert')['type'] }}">
                            {{ session('alert')['message'] }}
                        </x-alert>
                    @endif

                    @if($errors->any())
                        @foreach ($errors->all() as $error)
                            <div class="alert alert-danger">{{ $error }}</div>
                        @endforeach
                    @endif

                    <div class="row">
                        <div class="col-lg-8">

                            <div class="mb-4">
                                <label for="newsletterTitle" class="form-label">Titre de la newsletter <span class="required">*</span></label>
                                <input type="text" class="form-control" id="newsletterTitle" name="title" required 
                                    placeholder="Ex: Newsletter Hebdomadaire #48 - Actualités de la semaine">
                            </div>

                            <div class="mb-4">
                                <label for="newsletterSubject" class="form-label">Objet de l'email <span class="required">*</span></label>
                                <input type="text" class="form-control" id="newsletterSubject" name="subject" required
                                    placeholder="Ex: 🎵 Découvrez les talents ivoiriens à l'honneur cette semaine !">
                            </div>

                            <div class="row">
                                <div class="col-md-12 mb-4">
                                    <label for="newsletterCategory" class="form-label">Catégorie <span class="required">*</span></label>
                                    <select class="form-select" id="newsletterCategory" name="category" required>
                                        <option value="">Sélectionner une catégorie</option>
                                        <option value="hebdomadaire">Newsletter Hebdomadaire</option>
                                        <option value="actualites">Actualités</option>
                                        <option value="musique">Spéciale Musique</option>
                                        <option value="programme">Programme</option>
                                        <option value="interview">Interview</option>
                                        <option value="evenement">Événements</option>
                                        <option value="culture">Culture</option>
                                        <option value="sport">Sport</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4 contenu">
                                <label class="form-label">Contenu de la newsletter <span class="required">*</span></label>
                                <div class="editor-toolbar">
                                </div>
                                <textarea contenteditable="true" name="content" class="content-editor" id="contentEditor">
                                    <h2>Bonjour chers auditeurs de Hayba FM !</h2>
                                    <p>Nous espérons que vous allez bien...</p>
                                </textarea>
                            </div>
                        </div>

                        <!-- Image de couverture -->
                        <div class="col-lg-4">
                            <div class="mb-4">
                                <label class="form-label">Image de couverture</label>
                                <div class="upload-zone" onclick="document.getElementById('coverImage').click()">
                                    <div class="upload-icon"><i class="fas fa-image"></i></div>
                                    <div class="upload-text">Cliquer pour ajouter une image</div>
                                    <div class="upload-subtext">JPG, PNG ou JPEG (max 5MB)</div>
                                    <input type="file" id="coverImage" name="cover_image" accept=".jpg,.jpeg,.png,.gif" style="display: none;">
                                </div>
                                <!-- Ajoutez ceci pour voir le fichier sélectionné -->
                                <div id="fileName" class="mt-2 small text-muted" style="display: none;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Bouton -->
                    <div class="btn-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i> Envoyer
                        </button>
                    </div>
                </form>


            </div>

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