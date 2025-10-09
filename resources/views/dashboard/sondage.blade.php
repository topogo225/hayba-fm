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

    <!-- Summernote boostrap -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS de Summernote -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs5.min.css" rel="stylesheet">

    <!-- jQuery summernote -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <!-- JS de Summernote -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs5.min.js"></script>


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

        </div>

    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/xsec1m6agomkjknsjj243db2ngw6efbia80c0g83l416qykj/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    
    {{-- @vite("resources/js/dashboard/sondage.js") --}}

    <script src="{{ asset("js/dashboard/sondage.js") }}"></script>

</body>
</html>