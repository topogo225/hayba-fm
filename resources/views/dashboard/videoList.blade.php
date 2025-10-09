<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Liste des podcasts Vidéo - Hayba FM</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- @vite("resources/css/dashboard/videos.css") --}}

    <link rel="stylesheet" href="{{ asset('css/dashboard/videos.css') }}">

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
                <h1 class="page-title">Gestion des Contenus Vidéo</h1>
            </div>

            @include("dashboard.link")

        </div>

        <div class="dashboard-content">
            <!-- Liste des contenus vidéo -->
            <div class="video-table-section fade-in">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-list"></i>
                        Contenus Vidéo
                    </h3>

                    <!-- Statistiques mini -->
                    {{-- <div class="stats-mini">
                        <div class="stat-mini">
                            <div class="stat-mini-value">89</div>
                            <div class="stat-mini-label">Total</div>
                        </div>
                        <div class="stat-mini">
                            <div class="stat-mini-value">67</div>
                            <div class="stat-mini-label">Actifs</div>
                        </div>
                        <div class="stat-mini">
                            <div class="stat-mini-value">15</div>
                            <div class="stat-mini-label">Archivés</div>
                        </div>
                        <div class="stat-mini">
                            <div class="stat-mini-value">7</div>
                            <div class="stat-mini-label">En attente</div>
                        </div>
                    </div> --}}
                </div>


                <!-- Tableau des contenus -->
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Vidéo</th>
                                <th>Créateur</th>
                                <th>Catégorie</th>
                                <th>Contenu</th>
                                <th>Statut</th>
                                <th>Date d'ajout</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody id="videoTableBody">
                            @forelse ($videos as $video)
                            {{-- {{ $video->description }} --}}
                            {{-- @dd($video->description) --}}
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="mini-thumbnail me-3">
                                                <i class="fas fa-video"></i>
                                                @if($video->url)
                                                    <button class="mini-play-btn" onclick="openMedia('{{ $video->url }}', 'video')">
                                                        <i class="fas fa-play"></i>
                                                    </button>
                                                @endif
                                            </div>
                                            <div>
                                                <h6 class="mb-1">{{ $video->titre }}</h6>
                                                <small class="text-muted">ID: #VID{{ str_pad($video->id, 3, '0', STR_PAD_LEFT) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $video->employe->user?->nom ?? 'Inconnu' }}</td>
                                    <td>
                                        <span class="badge bg-success">{{ $video->categorieMedia?->libelle ?? '-' }}</span>
                                    </td>
                                    <td>
                                        {{-- {!! Str::limit($video->description, 200, '...') !!} --}}
                                        {!! Str::limit(strip_tags($video->description), 150, '...') !!}
                                    </td>
                                    <td>
                                        <span class="status-badge status-{{ $video->statutMedia?->libelle ?? 'inactive' }}">
                                            {{ ucfirst($video->statutMedia?->libelle ?? 'Inactif') }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($video->created_at)
                                            <div>{{ $video->created_at->format('d M Y') }}</div>
                                            <small class="text-muted">{{ $video->created_at->format('H:i') }}</small>
                                        @endif
                                    </td>

                                    @if ($video->employe_id === auth()->user()->employe->id)
                                        <td>
                                            <div class="d-flex">
                                                <a href="{{ route('dashboard.videos.edit', $video) }}" class="action-btn btn-edit" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                {{-- @if($video->url)
                                                    <a href="{{ asset('storage/' . $video->url) }}" download class="action-btn btn-download" title="Télécharger">
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                @endif --}}
                                                <form action="{{ route('dashboard.videos.destroy', $video) }}" method="POST" style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="action-btn btn-delete" title="Supprimer" onclick="return confirm('Voulez-vous vraiment supprimer cette vidéo ?');">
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
                                            Aucune vidéo trouvée.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <!-- Modal vidéo -->
                <div id="mediaModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100vh; 
                    background: rgba(0,0,0,0.8); justify-content:center; align-items:center; z-index:9999;">
                    <div style="position:relative; max-width:80%; width:800px; background:#000; border-radius:8px; padding:20px;">
                        <button onclick="closeMedia()" 
                                style="position:absolute; top:10px; right:10px; color:#fff; font-size:24px; background:none; border:none; cursor:pointer;">
                            &times;
                        </button>

                        <!-- Zone dynamique -->
                        <div id="mediaContent" style="width:100%; height:450px; border-radius:8px;"></div>
                    </div>
                </div>

                <!-- Pagination -->
                <nav class="mt-4">
                    {{ $videos->links() }}
                </nav>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/xsec1m6agomkjknsjj243db2ngw6efbia80c0g83l416qykj/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

    {{-- @vite("resources/js/dashboard/videos.js") --}}

    <script src="{{ asset("js/dashboard/videos.js") }}"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    
</body>
</html>