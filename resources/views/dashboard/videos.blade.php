<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Contenus Vidéo - Hayba FM</title>
    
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

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Video Upload Form -->
            <div class="form-section fade-in">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-cloud-upload-alt"></i>
                        Ajouter un Contenu Vidéo
                    </h3>
                </div>

                <form id="videoForm" class="needs-validation" 
                    action="{{ isset($video) ? route('dashboard.videos.update', $video->id) : route('dashboard.videos.store') }}" 
                    method="POST" enctype="multipart/form-data" novalidate>
                    
                    @csrf
                    @if(isset($video))
                        @method('PUT')
                    @endif

                    @if (session()->has('alert'))
                        <x-alert type="{{ session('alert')['type'] }}">
                            {{ session('alert')['message'] }}
                        </x-alert>
                    @endif

                    <div class="row">
                        <div class="col-lg-6">
                            <!-- Fichier vidéo -->
                            <div class="mb-4">
                                <label class="form-label">Fichier Vidéo *</label>

                                <input type="text" name="url" placeholder="Ex : https://www.youtube.com/watch?v=dfhZFB6xmkE" 
                                                    class="form-control @error('url') is-invalid @enderror" 
                                                    value="{{ old('url', $video->url ?? '') }}">

                                @error('url')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror

                                {{-- <div class="video-upload" id="videoUpload">

                                    <i class="fas fa-video upload-icon"></i>
                                    <div class="upload-text">Glissez votre fichier vidéo ici</div>
                                    <div class="upload-subtext">ou cliquez pour parcourir (MP4, AVI, MOV, MKV)</div>
                                    <input type="file" id="videoFile" name="url" accept="video/*" style="display: none;">

                                    @if(isset($video) && $video->url)
                                        <video id="videoPreview" controls style="width:100%; max-height:200px;">
                                            <source src="{{ asset('storage/' . $video->url) }}" type="video/mp4">
                                        </video>
                                    @else
                                        <video id="videoPreview" controls style="display:none; width:100%; max-height:200px;"></video>
                                    @endif

                                </div> --}}
                            </div>

                            <!-- Sous-titre -->
                            <div class="mb-4">
                                <label for="videoSubtitle" class="form-label">Sous-titre *</label>
                                <input type="text" class="form-control @error('subtitle') is-invalid @enderror" 
                                    id="videoSubtitle" name="subtitle" 
                                    value="{{ old('subtitle', $video->subtitle ?? '') }}" 
                                    placeholder="Sous-titre du contenu vidéo..." required>
                                @error('subtitle')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Contenu -->
                            <div class="mb-4">
                                <label for="videoContent" class="form-label">Contenu *</label>
                                <textarea class="form-control @error('content') is-invalid @enderror" 
                                        id="videoDescription" name="content" rows="4" 
                                        placeholder="Contenu du vidéo..." required>{{ old('content', $video->description ?? '') }}</textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <!-- Titre -->
                            <div class="mb-4">
                                <label for="videoTitle" class="form-label">Titre *</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                    id="videoTitle" name="title" 
                                    value="{{ old('title', $video->titre ?? '') }}" 
                                    placeholder="Titre du contenu vidéo..." required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Catégorie -->
                            <div class="mb-4">
                                <label for="videoCategory" class="form-label">Catégorie *</label>
                                <select class="form-select @error('category') is-invalid @enderror" id="videoCategory" name="category" required>
                                    <option value="">-- Choisir une catégorie --</option>
                                    @foreach(['actualite','sport','culture','economie','politique','societe','international','technologie'] as $cat)
                                        <option value="{{ $cat }}" 
                                            {{ old('category', $video->categorieMedia->libelle ?? '') == $cat ? 'selected' : '' }}>
                                            {{ ucfirst($cat) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Statut -->
                            <div class="mb-4">
                                {{-- <label for="videoStatus" class="form-label">Statut *</label>
                                <select class="form-select @error('status') is-invalid @enderror" id="videoStatus" name="status" required>
                                    <option value="">-- Choisir un statut --</option>
                                    @foreach(['brouillon'=>'Brouillon','publié'=>'Publié','archive'=>'Archivé'] as $key => $label)
                                        <option value="{{ $key }}" {{ old('status', $video->statutMedia->libelle ?? 'draft') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror --}}
                                <input type="hidden" name="status" value="publie">
                            </div>

                            <!-- Tags -->
                            <div class="mb-4">
                                <label for="videoTags" class="form-label">Tags *</label>
                                <input type="text" class="form-control @error('tags') is-invalid @enderror" 
                                    id="videoTags" name="tags" 
                                    value="{{ old('tags', isset($video) ? $video->tags->pluck('libelle')->implode(', ') : '') }}" 
                                    placeholder="Tags séparés par des virgules..." required>
                                <small class="form-text text-muted">Ex: musique, clip, artiste, 2024</small>
                                @error('tags')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>

                    <div class="d-flex gap-3 justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            {{ isset($video) ? 'Mettre à jour la vidéo' : 'Enregistrer la vidéo' }}
                        </button>
                    </div>
                </form>


            </div>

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

</body>
</html>