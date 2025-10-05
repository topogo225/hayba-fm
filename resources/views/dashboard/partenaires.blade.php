<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Partenaires - Hayba FM</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- @vite("resources/css/dashboard/partenaires.css") --}}

    <link rel="stylesheet" href="{{ asset('css/dashboard/partenaires.css') }}">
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
                <h1 class="page-title">Gestion des Partenaires</h1>
            </div>

            @include("dashboard.link")

        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Partner Form -->
            <div class="form-section fade-in">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-plus-circle"></i>
                        Nouveau Partenaire
                    </h3>
                </div>

                @if (session('alert'))
                    <x-alert type="{{ session('alert.type') }}">
                        {{ session('alert.message') }}
                    </x-alert>
                @endif


                <form id="partnerForm" class="needs-validation" method="POST" 
                    action="{{ isset($partenaire) ? route('dashboard.partenaires.update', $partenaire->id) : route('dashboard.partenaires.store') }}" 
                    enctype="multipart/form-data" novalidate>

                    @csrf
                    @if(isset($partenaire))
                        @method("PUT")
                    @endif

                    @if($errors->any())
                        @foreach ($errors->all() as $error)
                            <div class="alert alert-danger">{{ $error }}</div>
                        @endforeach
                    @endif

                    <div class="row">
                        <div class="col-lg-8">
                            <!-- Nom de l'organisation -->
                            <div class="mb-4">
                                <label for="partnerName" class="form-label">Nom de l'organisation *</label>
                                <input type="text" name="nom" class="form-control" id="partnerName"
                                    placeholder="Entrez le nom de l'organisation..."
                                    value="{{ old('nom', $partenaire->nom ?? '') }}" required>
                                <div class="invalid-feedback">
                                    Veuillez saisir le nom de l'organisation.
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mb-4">
                                <label for="partnerDescription" class="form-label">Description *</label>
                                <textarea class="form-control" name="description" id="partnerDescription" rows="4" required
                                        placeholder="Décrivez l'organisation et ses activités...">{{ old('description', $partenaire->description ?? '') }}</textarea>
                                <div class="invalid-feedback">
                                    Veuillez saisir une description.
                                </div>
                            </div>

                            <!-- Informations de contact -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="partnerEmail" class="form-label">Email principal *</label>
                                    <input type="email" name="email" class="form-control" id="partnerEmail"
                                        placeholder="contact@partenaire.com"
                                        value="{{ old('email', $partenaire->email ?? '') }}" required>
                                    <div class="invalid-feedback">
                                        Veuillez saisir un email valide.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="partnerPhone" class="form-label">Téléphone</label>
                                    <input type="tel" name="contact" class="form-control" id="partnerPhone"
                                        placeholder="+225 XX XX XX XX"
                                        value="{{ old('contact', $partenaire->contact ?? '') }}">
                                </div>
                            </div>

                            <!-- Site web et réseaux sociaux -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="partnerWebsite" class="form-label">Site web</label>
                                    <input type="url" name="site_web" class="form-control" id="partnerWebsite"
                                        placeholder="https://www.partenaire.com"
                                        value="{{ old('site_web', $partenaire->site_web ?? '') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="partnerSocial" class="form-label">Réseaux sociaux</label>
                                    <input type="text" name="reseaux" class="form-control" id="partnerSocial"
                                        placeholder="@partenaire ou liens sociaux"
                                        value="{{ old('reseaux', $partenaire->reseaux ?? '') }}">
                                </div>
                            </div>

                            <!-- Adresse -->
                            <div class="mb-4">
                                <label for="partnerAddress" class="form-label">Adresse complète</label>
                                <textarea class="form-control" name="adresse" id="partnerAddress" rows="2"
                                        placeholder="Adresse physique de l'organisation...">{{ old('adresse', $partenaire->adresse ?? '') }}</textarea>
                            </div>

                            <!-- Secteur d'activité -->
                            <div class="mb-4">
                                <label for="partnerSector" class="form-label">Secteur d'activité</label>
                                <input type="text" name="secteur_activite" class="form-control" id="partnerSector"
                                    placeholder="Ex: Technologie, Éducation, Santé..."
                                    value="{{ old('secteur_activite', $partenaire->secteur_activite ?? '') }}">
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <!-- Logo -->
                            <div class="mb-4">
                                <label class="form-label">Logo de l'organisation</label>
                                <div class="image-upload" id="logoUpload">
                                    <i class="fas fa-building fa-3x text-muted mb-3"></i>
                                    <h6 class="text-muted">Cliquez pour choisir un logo</h6>
                                    <p class="text-muted small">Format PNG ou SVG recommandé</p>
                                    <input type="file" name="logo" id="logoFile" accept="image/*" style="display: none;">

                                    @if(isset($partenaire) && $partenaire->logo)
                                        <img src="{{ asset('storage/' . $partenaire->logo) }}" class="image-preview" style="max-width: 200px; margin-top: 10px;">
                                    @else
                                        <img id="logoPreview" class="image-preview" style="display: none; max-width: 200px; margin-top: 10px;">
                                    @endif
                                </div>
                            </div>

                            <!-- Type de partenariat -->
                            <div class="mb-4">
                                <label for="partnershipType" class="form-label">Type de partenariat *</label>
                                <select class="form-select" name="type_partenariat" id="partnershipType" required>
                                    <option value="">Choisir le type</option>
                                    <option value="media" {{ old('type_partenariat', $partenaire->type_partenariat ?? '') == 'media' ? 'selected' : '' }}>Partenaire Média</option>
                                    <option value="sponsor" {{ old('type_partenariat', $partenaire->type_partenariat ?? '') == 'sponsor' ? 'selected' : '' }}>Sponsor</option>
                                    <option value="technical" {{ old('type_partenariat', $partenaire->type_partenariat ?? '') == 'technical' ? 'selected' : '' }}>Partenaire Technique</option>
                                    <option value="community" {{ old('type_partenariat', $partenaire->type_partenariat ?? '') == 'community' ? 'selected' : '' }}>Partenaire Communautaire</option>
                                    <option value="institutional" {{ old('type_partenariat', $partenaire->type_partenariat ?? '') == 'institutional' ? 'selected' : '' }}>Partenaire Institutionnel</option>
                                </select>
                                <div class="invalid-feedback">
                                    Veuillez choisir un type de partenariat.
                                </div>
                            </div>

                            <!-- Date de début -->
                            <div class="mb-4">
                                <label for="startDate" class="form-label">Date de début du partenariat</label>
                                <input type="date" name="date_debut" class="form-control" id="startDate"
                                    value="{{ old('date_debut', $partenaire->date_debut ?? '') }}">
                            </div>

                            <!-- Date de fin -->
                            <div class="mb-4">
                                <label for="endDate" class="form-label">Date de fin</label>
                                <input type="date" name="date_fin" class="form-control" id="endDate"
                                    value="{{ old('date_fin', $partenaire->date_fin ?? '') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="d-flex gap-3 justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            {{ isset($partenaire) ? 'Mettre à jour le partenaire' : 'Enregistrer le partenaire' }}
                        </button>
                    </div>
                </form>

            </div>

            <!-- Liste des partenaires existants -->
            <div class="partners-list-section fade-in">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-list"></i>
                        Partenaires Existants
                    </h3>
                    
                </div>

                @forelse ($partenaires as $partenaire)
                    <div id="partnersList">
                        <!-- Partenaire -->
                        <div class="partner-card" data-type="media" data-status="active">
                            <div class="partner-header">
                                <div class="partner-logo">
                                    @if($partenaire->logo)
                                            <img src="{{ asset('storage/'.$partenaire->logo) }}" 
                                                alt="logo de l'entreprise" 
                                                style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px;">
                                    @else
                                        <i class="fas fa-newspaper"></i>
                                    @endif
                                </div>
                                <div class="partner-info">
                                    <h4 class="partner-name">{{ $partenaire->nom }}</h4>
                                    <p class="partner-description">
                                        {{ $partenaire->description }}
                                    </p>
                                    <div class="partner-meta">
                                        <span><i class="fas fa-envelope"></i> {{ $partenaire->email }}</span>
                                        <span><i class="fas fa-phone"></i> {{ $partenaire->contact }}</span>
                                        <span><i class="fas fa-globe"></i> <a href="{{ $partenaire->site_web }}"> {{ $partenaire->site_web }}</a></span>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                {{-- modifier --}}
                                <a href="{{ route('dashboard.partenaires.edit', $partenaire->id) }}" class="action-btn btn-edit" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>

                                {{-- supprimer --}}
                                <form method="POST" onclick="return confirm('voulez-vous supprimer le partenaire ?')" action="{{ route('dashboard.partenaires.delete', ['partenaire' => $partenaire->id]) }}">
                                    @csrf
                                    <button class="action-btn btn-deactivate" title="delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                            <div class="partner-actions">
                                <span class="status-badge status-active">Date début {{ $partenaire->date_debut }}</span>
                                <span class="status-badge status-active">Date fin {{ $partenaire->date_fin }}</span>
                                <span class="type-badge type-media">{{ $partenaire->type_partenariat }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Message si aucun résultat -->
                    <div id="noResults" class="text-center py-5" style="display: none;">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Aucun partenaire trouvé</h5>
                        <p class="text-muted">Essayez de modifier vos critères de recherche</p>
                    </div>
                @endforelse
                
            </div>
            <!-- Pagination -->
            <div class="mt-3">
                {{ $partenaires->links() }}
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/xsec1m6agomkjknsjj243db2ngw6efbia80c0g83l416qykj/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#partnerDescription', 
            height: 300,
            menubar: false,
            plugins: [
            'advlist autolink lists link image charmap preview anchor',
            'searchreplace visualblocks code fullscreen',
            'insertdatetime media table paste code help wordcount'
            ],
            toolbar: 'undo redo | formatselect | bold italic backcolor | \
                    alignleft aligncenter alignright alignjustify | \
                    bullist numlist outdent indent | removeformat | help',
            content_style: "body { font-family:Helvetica,Arial,sans-serif; font-size:14px }"
        });

        // Gestion du responsive
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
            }
        });

        // Quand on clique sur le cadre logo
        document.getElementById("logoUpload").addEventListener("click", function () {
            document.getElementById("logoFile").click();
        });

        // Quand on choisit un logo
        document.getElementById("logoFile").addEventListener("change", function (event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const preview = document.getElementById("logoPreview");
                    preview.src = e.target.result;
                    preview.style.display = "block";
                    preview.style.width = "100%";
                };
                reader.readAsDataURL(file);
            }
        });

    </script>
</body>
</html>