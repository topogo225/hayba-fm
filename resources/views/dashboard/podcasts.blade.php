<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Podcasts - Hayba FM</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- @vite("resources/css/dashboard/podcasts.css") --}}

    <link rel="stylesheet" href="{{ asset('css/dashboard/podcasts.css') }}">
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
                <h1 class="page-title">Gestion des Podcasts</h1>
            </div>

            @include("dashboard.link")

        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Podcast Form -->
            <div class="form-section fade-in">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-plus-circle"></i>
                        Nouveau Podcast
                    </h3>
                </div>

                <form id="podcastForm" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-lg-8">
                            <!-- Titre -->
                            <div class="mb-4">
                                <label for="podcastTitle" class="form-label">Titre du podcast *</label>
                                <input type="text" class="form-control" id="podcastTitle" placeholder="Entrez le titre de votre podcast..." required>
                                <div class="invalid-feedback">
                                    Veuillez saisir un titre pour le podcast.
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mb-4">
                                <label for="podcastDescription" class="form-label">Description *</label>
                                <textarea class="form-control" id="podcastDescription" rows="4" placeholder="Décrivez le contenu de votre podcast..." required></textarea>
                                <div class="invalid-feedback">
                                    Veuillez saisir une description.
                                </div>
                            </div>

                            <!-- Fichier Audio -->
                            <div class="mb-4">
                                <label class="form-label">Fichier audio *</label>
                                <div class="file-upload" id="audioUpload">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                    <h6 class="text-muted">Cliquez ici pour choisir un fichier audio</h6>
                                    <p class="text-muted small">Formats acceptés: MP3, WAV, AAC, OGG</p>
                                    <input type="file" id="audioFile" accept="audio/*" style="display: none;">
                                </div>
                                <div class="audio-player" id="audioPlayer" style="display:none;">
                                    <p><strong>Aperçu :</strong></p>
                                    <audio controls id="audioPreview"></audio>
                                </div>
                            </div>


                            <!-- Tags -->
                            <div class="mb-4">
                                <label for="podcastTags" class="form-label">Tags (séparés par des virgules)</label>
                                <input type="text" class="form-control" id="podcastTags" placeholder="actualité, débat, culture, interview...">
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <!-- Image de couverture -->
                            <div class="mb-4">
                                <label class="form-label">Image de couverture</label>
                                <div class="file-upload" id="coverUpload">
                                    <i class="fas fa-image fa-3x text-muted mb-3"></i>
                                    <h6 class="text-muted">Cliquez pour choisir une image</h6>
                                    <p class="text-muted small">Format carré recommandé (1400x1400px)</p>
                                    <input type="file" id="coverFile" accept="image/*" style="display: none;">
                                    <img id="coverPreview" class="file-preview" style="display: none; max-width: 100%; margin-top: 10px;">
                                </div>
                            </div>

                            <!-- Catégorie -->
                            <div class="mb-4">
                                <label for="podcastCategory" class="form-label">Catégorie *</label>
                                <select class="form-select" id="podcastCategory" required>
                                    <option value="">Choisir une catégorie</option>
                                    <option value="actualite">Actualité</option>
                                    <option value="culture">Culture</option>
                                    <option value="sport">Sport</option>
                                    <option value="economie">Économie</option>
                                    <option value="politique">Politique</option>
                                    <option value="societe">Société</option>
                                    <option value="interview">Interview</option>
                                    <option value="debat">Débat</option>
                                    <option value="musique">Musique</option>
                                    <option value="education">Éducation</option>
                                </select>
                                <div class="invalid-feedback">
                                    Veuillez choisir une catégorie.
                                </div>
                            </div>

                            <!-- Animateur/Présentateur -->
                            <div class="mb-4">
                                <label for="podcastHost" class="form-label">Animateur/Présentateur *</label>
                                <input type="text" class="form-control" id="podcastHost" placeholder="Nom de l'animateur" required>
                                <div class="invalid-feedback">
                                    Veuillez saisir le nom de l'animateur.
                                </div>
                            </div>

                            <!-- Durée (sera remplie automatiquement) -->
                            <div class="mb-4">
                                <label for="podcastDuration" class="form-label">Durée</label>
                                <input type="number" class="form-control" id="podcastDuration" placeholder="Sera calculée automatiquement">
                            </div>

                            <!-- Date de publication -->
                            <div class="mb-4">
                                <label for="publishDate" class="form-label">Date de publication</label>
                                <input type="datetime-local" class="form-control" id="publishDate">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Publier le Podcast
                        </button>
                    </div>
                </form>
            </div>

            <!-- Podcasts List -->
            <div class="podcasts-list-section fade-in">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-list"></i>
                        Liste des Podcasts
                    </h3>
                    <div class="stats-mini">
                        <div class="stat-mini">
                            <div class="stat-mini-value">47</div>
                            <div class="stat-mini-label">Total</div>
                        </div>
                        <div class="stat-mini">
                            <div class="stat-mini-value">38</div>
                            <div class="stat-mini-label">Publiés</div>
                        </div>
                    </div>
                </div>

                <!-- Search and Filter -->
                <div class="search-filter">
                    
                </div>

                <!-- Podcasts List -->
                <div class="podcasts-list">
                    <!-- Podcast -->
                    <div class="podcast-card">
                        <div class="podcast-header">
                            <div class="podcast-cover">
                                <i class="fas fa-microphone-alt"></i>
                            </div>
                            <div class="podcast-info">
                                <h5 class="podcast-title">Les Enjeux Économiques de 2024</h5>
                                <p class="podcast-description">
                                    Une analyse approfondie des défis économiques auxquels notre région fait face cette année. Avec des experts locaux et internationaux.
                                </p>
                                <div class="podcast-meta">
                                    <span><i class="fas fa-user"></i> Ahmed Diallo</span>
                                    <span><i class="fas fa-calendar"></i> 24 Sept 2024</span>
                                    <span><i class="fas fa-tag"></i> Économie</span>
                                    <span class="duration-badge"><i class="fas fa-clock"></i> 45:30</span>
                                    <span><i class="fas fa-play"></i> 1,247 écoutes</span>
                                </div>
                            </div>
                            <div class="d-flex flex-column align-items-end">
                                <span class="status-badge status-published mb-2">Publié</span>
                                <div class="podcast-actions">
                                    <button class="action-btn btn-play" title="Écouter">
                                        <i class="fas fa-play"></i>
                                    </button>
                                    <button class="action-btn btn-download" title="Télécharger">
                                        <i class="fas fa-download"></i>
                                    </button>
                                    <button class="action-btn btn-stats" title="Statistiques">
                                        <i class="fas fa-chart-bar"></i>
                                    </button>
                                    <button class="action-btn btn-edit" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="action-btn btn-delete" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <nav aria-label="Navigation des podcasts" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>
                        <li class="page-item active">
                            <a class="page-link" href="#">1</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">2</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">3</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    {{-- @vite("resources/js/dashboard/podcasts.js") --}}

    <script src="{{ asset("js/dashboard/podcasts.js") }}"></script>
    
</body>
</html>