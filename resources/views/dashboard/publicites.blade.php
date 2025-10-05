<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publicités Partenaires - Hayba FM</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- @vite("resources/css/dashboard/publicites.css") --}}

    <link rel="stylesheet" href="{{ asset('css/dashboard/publicites.css') }}">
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
                    <i class="fas fa-bullhorn"></i>
                    Publicités Partenaires
                </h1>
            </div>

            @include("dashboard.link")

        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">

            <form id="adCreationForm" novalidate method="POST" action="{{ route('dashboard.publicites.store') }}" enctype="multipart/form-data">
                @csrf

	            <div class="form-section active" data-section="1">
	                <h3 class="section-title">
	                    <i class="fas fa-info-circle"></i>
	                    Informations de base
	                </h3>
	                <p class="section-description">Renseignez les informations générales de votre campagne publicitaire.</p>

                    @if($errors->any())
                        @foreach ($errors->all() as $error)
                            <div class="alert alert-danger">{{ $error }}</div>
                        @endforeach
                    @endif

                    @if (session('alert'))
                        <x-alert type="{{ session('alert.type') }}">
                            {{ session('alert.message') }}
                        </x-alert>
                    @endif

	                <div class="row">
	                    <div class="col-lg-16">
	                        <div class="mb-4">
	                            <label for="adTitle" class="form-label">
	                                Nom de la campagne <span class="required">*</span>
	                            </label>
	                            <input type="text" name="titre" class="form-control" id="adTitle" required 
	                                   placeholder="Ex: Campagne Orange Money - Septembre 2024">
	                            <div class="form-text">Donnez un nom descriptif à votre campagne publicitaire</div>
	                        </div>

	                        <div class="mb-4">
	                            <label for="adDescription" class="form-label">
	                                Description de la campagne <span class="required">*</span>
	                            </label>
	                            <textarea class="form-control" id="adDescription" name="description" rows="4" required
	                                      placeholder="Décrivez les objectifs et le message principal de votre campagne..."></textarea>
	                            <div class="form-text">Expliquez le but et les objectifs de cette campagne</div>
	                        </div>

                            <!-- Date de début -->
                            <div class="mb-4">
                                <label for="startDate" class="form-label">Date de début</label>
                                <input type="date" name="date_debut" class="form-control" id="startDate">
                            </div>

                            <!-- Date de fin -->
                            <div class="mb-4">
                                <label for="endDate" class="form-label">Date de fin</label>
                                <input type="date" name="date_fin" class="form-control" id="endDate">
                            </div>

	                        <div class="row">
	                            <div class="col-md-12 mb-4">
	                                <label for="adPartner" class="form-label">
	                                    Partenaire <span class="required">*</span>
	                                </label>
	                                <select class="form-select" name="partenaire_id" id="adPartner" required>
	                                    <option value="">Sélectionner un partenaire</option>
	                                    @foreach ($partenaires as $partenaire)
                                            <option value="{{ $partenaire->id }}">{{ $partenaire->nom }}</option>
                                        @endforeach
	                                </select>
	                            </div>

	                        </div>
	                        
	                    </div>

	                </div>

                    <div class="col-lg-16">
                        <div class="mb-4">
                            <label class="form-label">Fichier de la publicité (png, jpg ou svg)</label>
                            <div class="upload-zone" onclick="document.getElementById('partnerLogo').click()">
                                <div class="upload-icon">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div class="upload-text">Cliquer pour choisir une image</div>
                                <div class="upload-subtext">PNG, JPG ou SVG (max 2MB)</div>
                                <input type="file" name="fichier" id="partnerLogo" accept="image/png, image/jpg, image/jpeg" style="display: none;">
                                <img id="coverPreview" class="file-preview" style="display: none; max-width: 100%; margin-top: 10px;">
                            </div>
                            <div class="file-preview" id="logoPreview"></div>
                        </div>
                    </div>

                    <button class="btn btn-primary">Enregistrer</button>

	            </div>

	        </form>

            <!-- Ads List Section -->
            <div class="ads-section fade-in">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-list"></i>
                        Liste des Publicités
                        
                    </h3>
                    
                    <div class="d-flex gap-2">
                        <span class="badge bg-primary ms-2">
                            {{ $totalPublicite }}
                        </span>
                    </div>
                </div>

                @forelse ($publicites as $publicite)
                    <div class="ad-card priority-high fade-in">
                        <div class="ad-header">
                            <div class="ad-preview">
                                @if($publicite->fichier)
                                    <img src="{{ asset('storage/' . $publicite->fichier) }}" 
                                        alt="Publicité {{ $publicite->titre }}">
                                @else
                                    <img src="https://via.placeholder.com/120x90/ff6b35/white?text=PUB" 
                                        alt="Placeholder publicité">
                                @endif
                            </div>

                            <div class="ad-info">
                                <div class="ad-title">
                                    {{ $publicite->titre }}
                                </div>

                                <div class="ad-partner">
                                    <i class="fas fa-building me-1"></i>
                                    {{ $publicite->partenaire->nom ?? 'Partenaire inconnu' }}
                                </div>

                                <div class="ad-description">
                                    {!! $publicite->description !!}
                                </div>

                                <div class="ad-meta">
                                    <span>
                                        <i class="fas fa-calendar-alt"></i>
                                        {{ optional($publicite->date_debut)->format('d M') ?? '' }} - 
                                        {{ optional($publicite->date_fin)->format('d M Y') ?? '' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="ad-actions">
                            <form action="{{ route('dashboard.publicites.delete', $publicite->id) }}" onclick="return confirm('voulez-vous supprimer cette publicité ?')" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn btn-delete">
                                    <i class="fas fa-trash me-1"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-warning">Aucune publicité trouvée</div>
                @endforelse


                <!-- Ad Card -->
                

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-4 pt-4 border-top">
                    {{ $publicites->links() }}
                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/xsec1m6agomkjknsjj243db2ngw6efbia80c0g83l416qykj/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    
    <script>
        tinymce.init({
            selector: '#adDescription', 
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

        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('show');
        });

        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const mobileBtn = document.getElementById('mobileMenuBtn');
            
            if (window.innerWidth <= 768 && !sidebar.contains(e.target) && !mobileBtn.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        })

        document.getElementById("partnerLogo").addEventListener("click", function () {
            document.getElementById("coverFile").click();
        });

        document.getElementById("partnerLogo").addEventListener("change", function (event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const preview = document.getElementById("coverPreview");
                    preview.src = e.target.result;
                    preview.style.display = "block";
                };
                reader.readAsDataURL(file);
            }
        });

    </script>

</body>
</html>