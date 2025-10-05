<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Sondages - Hayba FM</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- @vite("resources/css/dashboard/sondage.css") --}}

    <link rel="stylesheet" href="{{ asset('css/dashboard/sondage.css') }}">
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
                    <i class="fas fa-poll"></i>
                    Gestion des Sondages
                </h1>
            </div>

            @include("dashboard.link")

        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">

            <!-- Form Section -->
            <div class="form-section fade-in">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-plus"></i>
                        Créer un nouveau sondage
                    </h3>
                </div>

                <form id="pollForm" method="POST" action="{{ route('dashboard.sondage.store') }}">
                    @csrf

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

                    <div class="form-group col-12">
                        <label for="pollTitle" class="form-label">Titre du sondage *</label>
                        <input type="text" name="title" class="form-control" id="pollTitle" required placeholder="Entrez le titre du sondage">
                    </div>

                    <div class="form-group">
                        <label for="pollDescription" class="form-label">Description</label>
                        <textarea class="form-textarea" name="description" id="sondageDescription" placeholder="Décrivez votre sondage"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Options de réponse *</label>
                        <div class="options-container" id="optionsContainer">
                            <div class="option-item">
                                <span style="color: #6b7280; font-weight: 500; min-width: 60px;">Option 1</span>
                                <input type="text" name="option1" class="option-input" placeholder="Entrez la première option" required>
                            </div>
                            <div class="option-item">
                                <span style="color: #6b7280; font-weight: 500; min-width: 60px;">Option 2</span>
                                <input type="text" name="option2" class="option-input" placeholder="Entrez la deuxième option" required>
                            </div>
                            <div class="option-item">
                                <span style="color: #6b7280; font-weight: 500; min-width: 60px;">Option 3 (optionel)</span>
                                <input type="text" name="option3" class="option-input" placeholder="Entrez la troisième option">
                            </div>
                            <div class="option-item">
                                <span style="color: #6b7280; font-weight: 500; min-width: 60px;">Option 4 (optionel)</span>
                                <input type="text" name="option4" class="option-input" placeholder="Entrez la quatrième option">
                            </div>
                        </div>
                    </div>

                    <div class="form-row-6">
                        <div class="form-group">
                            <label for="pollStartDate" class="form-label">Date de début</label>
                            <input type="datetime-local" name="start_date" class="form-control" id="pollStartDate">
                        </div>
                        <div class="form-group">
                            <label for="pollEndDate" class="form-label">Date de fin</label>
                            <input type="datetime-local" name="end_date" class="form-control" id="pollEndDate">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save"></i>
                            Créer le sondage
                        </button>
                    </div>
                </form>

            </div>

            <!-- Polls List Section -->
            <div class="polls-section fade-in">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-list"></i>
                        Liste des sondages
                    </h3>
                    <span class="badge bg-info text-white">{{ $sondagesCount }} sondages</span>
                </div>

                <div class="polls-grid" id="pollsGrid">
                    @forelse ($sondagesAll as $sondage)
                        <div class="poll-card">

                            @php
                                $status = 'Terminé';
                                $badgeClass = 'bg-secondary';

                                if ($sondage->actif) {
                                    $now = now();
                                    
                                    if ($sondage->date_debut && $sondage->date_fin && 
                                        $now->gte($sondage->date_debut) && $now->lte($sondage->date_fin)) {
                                        $status = 'En cours';
                                        $badgeClass = 'bg-success';
                                    }
                                    elseif ($sondage->date_debut && $now->lt($sondage->date_debut)) {
                                        $status = 'À venir';
                                        $badgeClass = 'bg-info';
                                    }
                                }
                            @endphp

                            <div class="poll-header d-flex justify-content-between align-items-center">
                                <h4 class="poll-title mb-0">{{ $sondage->titre }}</h4>
                                <span class="badge {{ $badgeClass }}">
                                    {{ $status }}
                                </span>
                            </div>
                            
                            <p class="poll-description mt-2">
                                {!! Str::limit($sondage->description, 100, '...') !!}
                            </p>
                            
                            <div class="poll-options">
                                @foreach (['option1', 'option2', 'option3', 'option4'] as $opt)
                                    @if (!empty($sondage->$opt))
                                        @php
                                            $votes = $sondage->participations()->where('option_choisie', $opt)->count();
                                        @endphp
                                        <div class="poll-option d-flex justify-content-between">
                                            <span class="option-text">{{ $sondage->$opt }}</span>
                                            <span class="option-votes">{{ $votes }} vote{{ $votes > 1 ? 's' : '' }}</span>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            
                            <div class="poll-meta mt-3">
                                <div class="poll-stats d-flex gap-3">
                                    <div class="stat-item">
                                        <i class="fas fa-users me-1"></i> 
                                        {{ $sondage->participations_count }} participant{{ $sondage->participations_count > 1 ? 's' : '' }}
                                    </div>
                                    <div class="stat-item">
                                        <i class="fas fa-calendar-alt me-1"></i> 
                                        {{ $sondage->date_debut->format('d/m/Y H:i:s') }}
                                    </div>
                                    <div class="stat-item">
                                        <i class="fas fa-clock"></i> 
                                        {{ $sondage->date_fin->format('d/m/Y H:i:s') }}
                                    </div>
                                </div>
                            </div>
                            
                            <form method="POST" class="poll-actions mt-3" 
                                action="{{ route('dashboard.sondage.delete', $sondage->id) }}"
                                onsubmit="return confirm('Voulez-vous supprimer ce sondage ?')">
                                @csrf
                                @method("DELETE")
                                <button class="action-btn btn-delete">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </form>

                            <button type="button" class="btn btn-info btn-sm" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#pollModal"
                                    data-title="{{ $sondage->titre }}"
                                    data-description="{{ $sondage->description }}"
                                    data-option1="{{ $sondage->option1 }}"
                                    data-option2="{{ $sondage->option2 }}"
                                    data-option3="{{ $sondage->option3 }}"
                                    data-option4="{{ $sondage->option4 }}"
                                    data-date="{{ $sondage->created_at->format('d/m/Y H:i:s') }}"
                                    data-author= {{ $sondage->employe->user->nom }}
                                    data-status="{{ $status }}"
                                    >
                                <i class="fas fa-eye me-1"></i> Voir
                            </button>
                        </div>
                    @empty
                        <div class="alert alert-warning">Aucun sondage trouvé</div>
                    @endforelse
                </div>


            </div>
            <!-- Pagination -->
            <div class="mt-3">
                {{ $sondagesAll->links() }}
            </div>
        </div>

    </div>

    <!-- Modal -->
    <div class="modal fade" id="pollModal" tabindex="-1" aria-labelledby="pollModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="pollModalLabel">
                        <i class="fas fa-poll me-2"></i> Détails du sondage
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <h3 id="modalTitle"></h3>
                    <p class="text-muted mb-2">
                        <i class="fas fa-calendar-alt me-1"></i> <span id="modalDate"></span>
                        <i class="fas fa-user ms-3 me-1"></i> Créé par : <span id="modalAuthor"></span>
                        <span class="ms-3 badge" id="modalStatus"></span>
                    </p>
                    <hr>
                    <div id="modalDescription" class="mb-3"></div>
                    <div id="modalOptions">
                        <h5>Options :</h5>
                        <ul class="list-group" id="modalOptionsList"></ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/xsec1m6agomkjknsjj243db2ngw6efbia80c0g83l416qykj/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    
    @vite("resources/js/dashboard/sondage.js")

    <script src="{{ asset("js/dashboard/sondage.js") }}"></script>

</body>
</html>