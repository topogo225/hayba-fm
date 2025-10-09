<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Publicités Partenaires - Hayba FM</title>
    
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
                                    {!! Str::limit(strip_tags($publicite->description), 200, '...') !!}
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