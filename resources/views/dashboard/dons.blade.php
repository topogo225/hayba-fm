<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dons et Soutiens - Hayba FM</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- @vite("resources/css/dashboard/dons.css") --}}

    <link rel="stylesheet" href="{{ asset('css/dashboard/dons.css') }}">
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
                    <i class="fas fa-heart"></i>
                    Dons & Soutiens
                </h1>
            </div>

            @include("dashboard.link")

        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            
            <!-- Stats Cards -->
            <div class="stats-row fade-in">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(45deg, #10b981, #059669);">
                        <i class="fas fa-xof">XOF</i>
                    </div>
                    <div class="stat-value">{{ $donsCount }} FCFA</div>
                    <div class="stat-label">Total des Dons</div>
                </div>

            </div>

            {{-- <!-- Event Creation Form --> --}}
            {{-- <div class="event-form-section fade-in">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-calendar-plus"></i>
                        Créer un Événement de Collecte de Fonds
                    </h3>
                    <span class="badge bg-info text-white ms-2">Nouveau</span>
                </div>

                <form id="eventForm">
                    <div class="row">
                        <!-- Event Basic Information -->
                        <div class="col-lg-16">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="eventTitle" placeholder="Titre de l'événement" required>
                                <label for="eventTitle">Titre de l'événement *</label>
                            </div>

                            <div class="form-floating">
                                <textarea class="form-control" id="eventDescription" placeholder="Description détaillée" style="height: 120px" required></textarea>
                                <label for="eventDescription">Description de l'événement *</label>
                            </div>

                            <div class="card-body">
                                <h5 class="card-title text-primary mb-3">
                                    <i class="fas fa-target me-2"></i>
                                    Objectifs Financiers

                                </h5>

                                <div class="form-floating mb-3">
                                    <input type="number" class="form-control" id="fundingGoal" placeholder="Objectif de collecte" min="0" step="10" required>
                                    <label for="Objectifs">Objectifs Financiers *</label>
                                </div>

                            </div>
                            
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex gap-3 justify-content-end mt-4 pt-4 border-top">
                        <button type="button" class="btn btn-draft">
                            <i class="fas fa-save me-2"></i>
                            Sauvegarder en brouillon
                        </button>
                    </div>
                </form>

            </div> --}}

            <div class="donations-section fade-in">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-history"></i>
                        Dons Récents
                    </h3>
                    <span class="badge bg-success ms-2"></span>
                </div>

                @forelse ($dons as $don)
                    <div class="donation-card">
                        <div class="donation-header d-flex align-items-center">
                            <div class="donor-avatar me-3">
                            </div>

                            <div class="donor-info">
                                <div class="donor-name">{{ $don->nom }} {{ $don->prenom }}</div>
                                <div class="donation-amount fw-bold text-success">
                                    {{ number_format($don->montant, 0, ',', ' ') }} FCFA
                                </div>
                            </div>
                        </div>

                        <div class="donation-meta mt-2">
                            <span class="me-3">
                                <i class="fas fa-calendar-alt me-1"></i>
                                {{ optional($don->created_at)->format('d/m/Y H:i:s') ?? '—' }}
                            </span>
                            
                            <span class="me-3">
                                <i class="fas fa-hashtag me-1"></i>
                                {{ $don->transaction_id ?? $don->reference ?? '—' }}
                            </span>

                            <span class="me-3">
                                <i class="fas fa-info-circle me-1"></i>
                                {{ ucfirst($don->statut ?? '—') }}
                            </span>
                        </div>

                        @if(!empty($don->message))
                            <div class="donation-message mt-2">
                                {{ $don->message }}
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="alert alert-danger">Aucun don trouvé</div>
                @endforelse

                {{-- Pagination (hors boucle) --}}
                @if(method_exists($dons, 'links') && $dons->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-4 pt-4 border-top">
                        {{ $dons->links() }}
                    </div>
                @endif
            </div>

                
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    
    {{-- @vite("resources/js/dashboard/dons.js") --}}

    <script src="{{ asset("js/dashboard/dons.js") }}"></script>

</body>
</html>