<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abonnés Newsletter - Hayba FM</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- @vite("resources/css/dashboard/abonnes.css") --}}

    <link rel="stylesheet" href="{{ asset('css/dashboard/abonnes.css') }}">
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
                    <i class="fas fa-users"></i>
                    Abonnés Newsletter
                </h1>
            </div>

            @include("dashboard.link")

        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            
            <!-- Stats Cards -->
            <div class="stats-row fade-in">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(45deg, #ff6b35, #ffb800);">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-value">{{ $abonneCount }}</div>
                    <div class="stat-label">Total Abonnés</div>
                    <div class="stat-change positive">
                    </div>
                </div>

            </div>

            <!-- Subscribers Management Section -->
            <div class="subscribers-section fade-in">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-list-alt"></i>
                        Liste des Abonnés
                    </h3>
                    <span class="badge bg-primary">
                        @if ($abonneCount > 2)
                           {{ $abonneCount }} abonnés 
                           @else
                           {{ $abonneCount }} abonné
                        @endif
                    </span>
                </div>

                <!-- Table -->
                <div class="table-container">
                    <table class="table subscribers-table">
                        <thead>
                            <tr>
                                <th>Abonné</th> 
                                <th>Date d'inscription</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody id="subscribersTableBody">

                            @forelse ($abonneAll as $abonne)
                                <tr>
                                    <td>{{ $abonne->email }}</td>
                                    <td>{{ $abonne->date_abonnement->diffForHumans() }}</td>
                                    <td><span class="status-badge status-active">{{ $abonne->actif == 1 ? 'actif' : 'inactif'}}</span></td>
                                </tr>
                            @empty
                                <div class="alert alert-danger">Aucun utilisateur trouvé</div>
                            @endforelse

                            
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Pagination -->
            <div class="mt-3">
                {{ $abonneAll->links() }}
            </div>
        </div>
    </div>

    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('show');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const mobileBtn = document.getElementById('mobileMenuBtn');
            
            if (window.innerWidth <= 768 && !sidebar.contains(e.target) && !mobileBtn.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        })
    </script>
</body>
</html>