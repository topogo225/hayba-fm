<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Partenaires - Hayba FM</title>
    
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
                    <div id="noResults" class="text-center py-5" style="display: flex;">
                        <h5 class="text-muted">Aucun partenaire trouvé</h5>
                    </div>
                @endforelse
                
            </div>
            <!-- Pagination -->
            <div class="mt-3">
                {{ $partenaires->links() }}
            </div>
        </div>
    </div>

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