<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Liste des podcasts audios - Hayba FM</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/dashboard/audios.css') }}">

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
                <h1 class="page-title">Gestion podcasts</h1>
            </div>

            @include("dashboard.link")

        </div>

        <!-- Audio Preview Player (Hidden by default) -->
        <div class="content-section" id="audioPreview" style="display: none;">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-play-circle me-2"></i>
                    Prévisualisation
                </h3>
            </div>
            <div class="audio-player">
                <button class="play-btn" id="previewPlayBtn">
                    <i class="fas fa-play"></i>
                </button>
                <div class="audio-info">
                    <h6 class="audio-title" id="previewTitle">Titre de l'audio</h6>
                    <div class="audio-duration" id="previewDuration">00:00 / 00:00</div>
                </div>
                <audio id="previewAudioElement" style="display: none;"></audio>
            </div>
        </div>

        <!-- Audio List -->
        <div class="dashboard-content">
            <div class="content-section">
                <div class="section-header">

                    <h3 class="section-title">
                        <i class="fas fa-list me-2"></i>
                        Liste des podcasts
                    </h3>

                </div>
                
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Titres</th>
                                <th>Ajouté par</th>
                                <th>descriptions</th>
                                <th>Catégories</th>
                                <th>Statuts</th>
                                <th>Dates d'ajout</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($audios as $audio)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="audio-thumbnail me-3">
                                                <i class="fas fa-music"></i>
                                            </div>
                                            <div>
                                                <strong>{{ $audio->titre }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    @foreach($audio->tags as $tag)
                                                        #{{ $tag->libelle }} 
                                                    @endforeach
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $audio->employe->user?->nom ?? 'Inconnu' }}</td>
                                    <td>{!! Str::limit(strip_tags($audio->description), 200, '...') !!}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $audio->categorieMedia?->libelle ?? '-' }}</span>
                                    </td>
                                    <td>
                                        <span class="status-badge status-{{ $audio->statutMedia?->libelle ?? 'inactive' }}">
                                            {{ ucfirst($audio->statutMedia?->libelle ?? 'Inactif') }}
                                        </span>
                                    </td>
                                    <td>{{ $audio->created_at->format('d/m/Y') ?? '-' }}</td>

                                    @if ($audio->employe_id === auth()->user()->employe->id)
                                        <td>
                                            <div class="action-buttons">
                                                <a href="{{ route('dashboard.audios.edit', $audio) }}" class="action-btn edit" title="Éditer">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                @if($audio->url)
                                                    <a href="{{ $audio->url }}" target="_blank" class="action-btn download" title="Ouvrir le lien">
                                                        <i class="fas fa-link"></i>
                                                    </a>

                                                    <button class="action-btn download" 
                                                            onclick="playAudio('{{ $audio->url }}', '{{ $audio->titre }}')">
                                                        <i class="fas fa-play"></i>
                                                    </button>
                                                @endif
                                                
                                                <form action="{{ route('dashboard.audios.destroy', $audio) }}" method="POST" style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="action-btn delete" title="Supprimer" onclick="return confirm('Voulez-vous vraiment supprimer cet audio ?');">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <div class="alert alert-warning">
                                            Aucun audio trouvé.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>



                    </table>
                </div>

                
                
                <!-- Pagination -->
                <nav aria-label="Navigation des pages" class="mt-4">
                    {{ $audios->links() }}
                </nav>
            </div>
        </div>

        <div id="audioPopup" style="
            display:none; position:fixed; inset:0; width:100%; height:100vh;
            background: rgba(0,0,0,0.8); justify-content:center; align-items:center;
            z-index:99999; backdrop-filter: blur(3px);">
            <div style="
                position:relative; max-width:700px; width:90%; background:#fff;
                border-radius:10px; padding:20px; box-shadow:0 4px 20px rgba(0,0,0,0.3);">
                <button id="closeAudioPopup"
                        style="position:absolute; top:10px; right:10px; font-size:24px;
                        background:none; border:none; cursor:pointer; color:#333;">
                    &times;
                </button>

                <h4 id="audioPopupTitle" style="margin-bottom:15px; text-align:center;">
                    Lecture audio
                </h4>

                <div style="position:relative; width:100%; padding-bottom:56.25%; height:0; overflow:hidden; border-radius:8px;">
                    <iframe id="audioIframe"
                            src=""
                            allow="autoplay"
                            allowfullscreen
                            style="position:absolute; top:0; left:0; width:100%; height:100%; border:none;">
                    </iframe>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/xsec1m6agomkjknsjj243db2ngw6efbia80c0g83l416qykj/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    
    {{-- @vite("resources/js/dashboard/audios.js") --}}

    <script src="{{ asset("js/dashboard/audios.js") }}"></script>
    
</body>
</html>