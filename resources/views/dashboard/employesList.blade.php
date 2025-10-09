<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Redacteurs - Hayba FM</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- @vite("resources/css/dashboard/employes.css") --}}

    <link rel="stylesheet" href="{{ asset('css/dashboard/employes.css') }}">
</head>
<body>

    <!-- Sidebar -->
    @include('dashboard.sidebar')

        <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navigation -->
        <div class="top-nav">
            <div class="d-flex align-items-center">
                <button class="mobile-menu-btn me-3" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="page-title">Gestion des Redacteurs</h1>
            </div>

            @include("dashboard.link")

        </div>

        <div class="dashboard-content">
            <div class="employee-table-section fade-in">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-users"></i>
                        Liste des Redacteurs
                    </h3>
                </div>

                <!-- Tableau des Redacteurs -->
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Redacteur</th>
                                <th>Profession</th>
                                <th>Genre</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Statut</th>
                                <th>Localité</th>
                                {{-- <th>Actions</th> --}}
                            </tr>
                        </thead>
                        <tbody>

                            @forelse ($employes as $employe)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <h6 class="mb-1">{{ "{$employe->user->nom} " }}</h6>
                                                <small class="text-muted">{{ $employe->user->prenom }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $employe->user->profession }}</td>
                                    <td>
                                        <span class="dept-badge dept-direction">{{ $employe->user->genre->libelle }}</span>
                                    </td>
                                    <td>{{ $employe->user->email }}</td>
                                    <td>{{ $employe->user->telephone }}</td>
                                    <td>
                                        {{-- @dd($employe->toArray()) --}}
                                        <span class="status-badge status-actif">{{ $employe->statut ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <div>{{ $employe->user->localite->libelle }}</div>
                                        
                                    </td>
                                    <td>
                                        {{-- @dd(auth()->id()) --}}

                                        {{-- @if (auth()->id() && $employe->id !== auth()->id())
                                            <form method="POST" class="d-flex">
                                                @csrf
                                                @method("DELETE")
                                                <button class="action-btn btn-delete" onclick="return confirm('voulez-vous supprimer cet Redacteur ?')" title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif --}}
                                        
                                    </td>
                                </tr>
                            @empty
                                <div class="alert alert-waring">Aucun Redacteur trouvé</div>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <nav class="mt-4">
                    {{ $employes->links() }}
                </nav>

            </div>
        </div>
    </div>
    
</body>
</html>