<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abonnements - Hayba FM</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- @vite("resources/css/dashboard/abonnements.css") --}}

    <link rel="stylesheet" href="{{ asset('css/dashboard/abonnements.css') }}">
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
                    <i class="fas fa-crown"></i>
                    Gestion des Abonnements
                </h1>
            </div>

            @include("dashboard.link")

        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            
            <!-- Stats Cards -->
            <div class="stats-row fade-in">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(45deg, #4f46e5, #7c3aed);">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-value">{{ $abonnementsCount }}</div>
                    <div class="stat-label"></div>
                    <div class="stat-change positive">
                    </div>
                </div>
            </div>

            <!-- Recent Subscribers -->
            <div class="subscribers-section fade-in">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-user-plus"></i>
                        Abonnés Récents
                    </h3>
                    <span class="badge bg-success ms-2">{{ $abonnementsCount }} abonnements</span>
                </div>

                @forelse ($abonnements as $abonnement)
                    <div class="subscriber-card">
                        <div class="subscriber-header">
                            <div class="subscriber-avatar">
                                
                            </div>
                            <div class="subscriber-info">
                                <div class="subscriber-name">{{ $abonnement->client->user->nom . $abonnement->client->user->prenom }}</div>
                                <div class="subscriber-email">{{ $abonnement->client->user->email }}</div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="plan-badge">{{ $abonnement->type_abonnement }}</span>
                                <span class="status-badge status-active">{{ $abonnement->statut }}</span>
                            </div>
                        </div>
                        <div class="subscriber-meta">
                            <span>
                                <i class="fas fa-calendar-alt"></i>
                                Inscrit le {{ $abonnement->created_at->format("d/m/Y H:i:s") }}
                            </span>
                            <span>
                                <i class="fas fa-calendar-check"></i>
                                Expire le {{ $abonnement->date_fin }}
                            </span>
                            <span>
                                <i class="fas fa-credit-card"></i>
                                {{ $abonnement->transaction->moyen_paiement }}
                            </span>
                        </div>
                        <div class="subscriber-actions">
                            <button class="action-btn btn-suspend">
                                <i class="fas fa-pause"></i>
                                Suspendre
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-danger">Aucun abonnement trouvé</div>
                @endforelse

                <!-- Subscriber Card -->
                

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-4 pt-4 border-top">
                    {{ $abonnements->links() }}
                </div>
            </div>
            
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    
    <script src="{{ asset("js/dashboard/abonnements.js") }}"></script>

</body>
</html>">