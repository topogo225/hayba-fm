<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Redacteurs - Hayba FM</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    @vite("resources/css/dashboard/employes.css")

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

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Employee Add Form -->
            <div class="form-section fade-in">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-user-plus"></i>
                        Ajouter un Redacteur
                    </h3>
                </div>

                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <div class="alert alert-danger">
                            {{ $error }}
                        </div>
                    @endforeach
                @endif

                @if (session()->has('alert'))
                    <x-alert type="{{ session('alert')['type'] }}">
                        {{ session('alert')['message'] }}
                    </x-alert>
                @endif

                <form id="employeeForm" class="needs-validation" novalidate method="POST" action="{{ route('dashboard.employes.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="row">

                                <div class="col-md-6 mb-4">
                                    <label for="firstName" class="form-label">Prénom *</label>
                                    <input type="text" name="prenom" class="form-control" id="firstName" placeholder="Prénom..." value="{{ old('prenom') }}" required>
                                    <div class="invalid-feedback">
                                        Veuillez saisir un prénom.
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="lastName" class="form-label">Nom *</label>
                                    <input type="text" name="nom" class="form-control" id="lastName" placeholder="Nom de famille..." value="{{ old('nom') }}" required>
                                    <div class="invalid-feedback">
                                        Veuillez saisir un nom.
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" name="email" class="form-control" id="email" placeholder="email@exemple.com" value="{{ old('email') }}" required>
                                    <div class="invalid-feedback">
                                        Veuillez saisir un email valide.
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="phone" class="form-label">Téléphone</label>
                                    <input type="tel" name="telephone" class="form-control" id="phone" placeholder="+225 XX XX XX XX" value="{{ old('telephone') }}">
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="position" class="form-label">Profession *</label>
                                    <input type="text" name="profession" class="form-control" id="position" placeholder="Titre du poste..." value="{{ old('profession') }}" required>
                                    <div class="invalid-feedback">
                                        Veuillez saisir un poste.
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="genre" class="form-label">Genre *</label>
                                    <select class="form-select" name="genre" required>
                                        <option value="">Choisir un genre</option>
                                        <option value="Homme" {{ old('genre') == 'Homme' ? 'selected' : '' }}>Homme</option>
                                        <option value="Femme" {{ old('genre') == 'Femme' ? 'selected' : '' }}>Femme</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Veuillez choisir un genre.
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="hireDate" class="form-label">Date de naissance *</label>
                                    <input type="date" name="date_naissance" class="form-control" id="hireDate" value="{{ old('date_naissance') }}" required>
                                    <div class="invalid-feedback">
                                        Veuillez saisir une date de naissance.
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="status" class="form-label">Statut *</label>
                                    <select class="form-select" name="statut" id="status" required>
                                        <option value="actif" {{ old('statut') == 'actif' ? 'selected' : '' }}>Actif</option>
                                        <option value="inactif" {{ old('statut') == 'inactif' ? 'selected' : '' }}>Inactif</option>
                                        <option value="conge" {{ old('statut') == 'conge' ? 'selected' : '' }}>En congé</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Veuillez choisir un statut.
                                    </div>
                                </div>

                                <div class="col-md-12 mb-4">
                                    <label class="form-label">Localité *</label>
                                    <input type="text" name="localite" class="form-control" placeholder="Ex: Abidjan..." value="{{ old('localite') }}" required>
                                    <div class="invalid-feedback">
                                        Veuillez saisir une localité.
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex gap-3 justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>
                                    Enregistrer
                                </button>
                            </div>
                        </div>
                    </div>
                </form>


            </div>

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

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    
    {{-- @vite("resources/js/dahsboard/employes.js") --}}

    <script src="{{ asset("js/dashboard/employes.js") }}"></script>

</body>
</html>