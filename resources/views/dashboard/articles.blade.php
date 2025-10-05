<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Articles - Hayba FM</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Quill Editor -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.7/quill.snow.min.css" rel="stylesheet">
    
    {{-- @vite("resources/css/dashboard/articles.css") --}}

    <link rel="stylesheet" href="{{ asset('css/dashboard/articles.css') }}">
    
</head>
<body>
    
    {{-- sidebar --}}
    @include('dashboard.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navigation -->
        <div class="top-nav">
            <div class="d-flex align-items-center">
                <button class="mobile-menu-btn me-3" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="page-title">Gestion des Articles</h1>
            </div>

            @include("dashboard.link")

        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Article Form -->
            <div class="form-section fade-in">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-plus-circle"></i>
                        Nouvel Article
                    </h3>
                </div>

                <form id="articleForm" class="needs-validation" 
                    action="{{ isset($article) ? route('dashboard.articles.update', $article->id) : route('dashboard.articles.store') }}" 
                    method="POST" enctype="multipart/form-data" novalidate>

                    @csrf
                    @if(isset($article))
                        @method('PUT')
                    @endif

                    @if (session()->has('alert'))
                        <x-alert type="{{ session('alert')['type'] }}">
                            {{ session('alert')['message'] }}
                        </x-alert>
                    @endif

                    <div class="row">
                        <div class="col-lg-8">
                            <!-- Titre -->
                            <div class="mb-4">
                                <label for="articleTitle" class="form-label">Titre *</label>
                                <input type="text" 
                                    class="form-control @error('title') is-invalid @enderror" 
                                    id="articleTitle" name="title" 
                                    placeholder="Entrez le titre de l'article..." 
                                    value="{{ old('title', $article->titre ?? '') }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Sous-titre -->
                            <div class="mb-4">
                                <label for="articleSubtitle" class="form-label">Sous-titre</label>
                                <input type="text" 
                                    class="form-control @error('subtitle') is-invalid @enderror" 
                                    id="articleSubtitle" name="subtitle" 
                                    placeholder="Sous-titre optionnel..." 
                                    value="{{ old('subtitle', $article->subtitle ?? '') }}">
                                @error('subtitle')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Contenu -->
                            <div class="mb-4">
                                <label for="articleContent" class="form-label">Contenu *</label>
                                <textarea class="form-control @error('content') is-invalid @enderror" 
                                    id="articleDescription" name="content" 
                                    style="height: 300px;" required>{{ old('content', $article->description ?? '') }}</textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tags -->
                            <div class="mb-4">
                                <label for="articleTags" class="form-label">Tags (séparés par des virgules)</label>
                                <input type="text"
                                    class="form-control @error('tags') is-invalid @enderror"
                                    id="articleTags"
                                    name="tags"
                                    placeholder="sport, actualité, culture..."
                                    value="{{ old('tags', isset($article) ? $article->tags->pluck('libelle')->implode(', ') : '') }}">
                                @error('tags')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <!-- Image -->
                            <div class="mb-4">
                                <label class="form-label">Image à la une</label>
                                <div class="image-upload" id="imageUpload">
                                    <input type="file" id="imageFile" name="image" class="form-control" accept="image/*">

                                    @if(isset($article) && $article->image)
                                        <img id="imagePreview" 
                                            src="{{ asset('storage/'.$article->image) }}" 
                                            style="max-width: 100%; margin-top: 10px;">
                                    @else
                                        <img id="imagePreview" 
                                            style="display:none; max-width: 100%; margin-top: 10px;">
                                    @endif

                                    @error('image')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4"> 
                                <label for="articleCategory" class="form-label">Catégorie *</label> 
                                <select class="form-select @error('category') is-invalid @enderror" id="articleCategory" name="category" required> 
                                    <option value="">Choisir une catégorie</option> 
                                    @foreach(['Politique','societe','culture','economie','politique', 'diaspora'] as $cat) 
                                    <option value="{{ strtolower($cat) }}" {{ old('category', isset($article) ? strtolower($article->categorieArticle->libelle) ?? '' : '') == $cat ? 'selected' : '' }}> {{ ucfirst($cat) }} </option> 
                                    @endforeach 
                                </select>
                                @error('category') 
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div> 
                                @enderror 
                            </div> 

                            <!-- Statut --> 
                            <div class="mb-4"> 
                                {{-- <label for="articleStatus" class="form-label">Statut</label> 
                                <select class="form-select @error('status') is-invalid @enderror" id="articleStatus" name="status"> 
                                    <option value="brouillon" {{ old('status', $article->status ?? '') == 'brouillon' ? 'selected' : '' }}>Brouillon</option> 
                                    <option value="publie" {{ old('status', $article->status ?? '') == 'publie' ? 'selected' : '' }}>Publié</option> 
                                    <option value="archive" {{ old('status', $article->status ?? '') == 'archive' ? 'selected' : '' }}>Archivé</option> 
                                </select> 
                                @error('status') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror  --}}
                                <input type="hidden" name="status" value="publie">
                            </div>

                            <!-- Type --> 
                            <div class="mb-4">
                                <label for="type_article" class="form-label">Type de l'article</label>
                                <select class="form-select @error('type_article') is-invalid @enderror" id="type_article" name="type_article">
                                    <option value="tribune" {{ old('type_article', $article->type_article ?? '') == 'tribune' ? 'selected' : '' }}>Tribune</option>
                                    <option value="analyse" {{ old('type_article', $article->type_article ?? '') == 'analyse' ? 'selected' : '' }}>Analyse</option>
                                    <option value="chronique" {{ old('type_article', $article->type_article ?? '') == 'chronique' ? 'selected' : '' }}>Chronique</option>
                                    <option value="reportage" {{ old('type_article', $article->type_article ?? '') == 'reportage' ? 'selected' : '' }}>Reportage</option>
                                    <option value="breve" {{ old('type_article', $article->type_article ?? '') == 'breve' ? 'selected' : '' }}>Brève</option>
                                </select>
                                @error('type_article')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>



                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> 
                            {{ isset($article) ? 'Mettre à jour l\'Article' : 'Publier l\'Article' }}
                        </button>
                    </div>
                </form>


            </div>

            <!-- Articles List -->
            <div class="articles-table-section fade-in">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-list"></i>
                        Liste des Articles
                    </h3>
                    <div class="stats-mini">
                        <div class="stat-mini">
                            <div class="stat-mini-value" id="totalArticles">{{ $totalArticles }}</div>
                            <div class="stat-mini-label">Total</div>
                        </div>
                        {{-- <div class="stat-mini">
                            <div class="stat-mini-value" id="publishedArticles">{{ $publishedArticles }}</div>
                            <div class="stat-mini-label">Publiés</div>
                        </div>
                        <div class="stat-mini">
                            <div class="stat-mini-value" id="draftArticles">{{ $draftArticles }}</div>
                            <div class="stat-mini-label">Brouillons</div>
                        </div> --}}
                    </div>

                </div>

                <!-- Articles Table -->
                <div class="table-responsive">
                    <table class="table table-striped align-middle" id="articlesTable">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Titre</th>
                                <th>Rubriques</th>
                                <th>Auteur</th>
                                <th>Types</th>
                                <th>Contenu</th>
                                <th>Date</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                            {{-- @dd($articles->filter(fn($a) => $a->type_article_id !== null)) --}}

                            @forelse($articles as $article)
                            
                                <tr>
                                    <td>
                                        @if($article->image)
                                            <img src="{{ asset('storage/'.$article->image) }}" 
                                                alt="Image de l'article" 
                                                style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px;">
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>

                                    <td>{{ $article->titre }}</td>

                                    <td>{{ $article->categorieArticle->libelle ?? '-' }}</td>

                                    <td>
                                        {{-- @php
                                            $status = $article->status ?? 'brouillon';
                                            $badgeClass = match($status) {
                                                'publie' => 'success',
                                                'archive' => 'secondary',
                                                default => 'warning'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $badgeClass }}">
                                            {{ ucfirst($status) }} --}}
                                        </span>
                                        {{ $article->employe->user->nom }}
                                    </td>


                                    <td>
                                        {{ $article->typeArticle->libelle ?? '-' }}
                                    </td>
                                    
                                    <td>
                                        {!! Str::limit($article->description, 200, '...') !!}
                                    </td>
                                    
                                    <td>
                                        {{ $article->created_at->format('d/m/Y H:i') }}
                                    </td>

                                    <!-- Actions -->
                                    @if ($article->employe_id === auth()->user()->employe->id)
                                        <td class="text-center">
                                            <a href="{{ route('dashboard.articles.edit', ['article' => $article->id]) }}" 
                                            class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('dashboard.articles.destroy', $article->id) }}" 
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Supprimer cet article ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">
                                        Aucun article publié.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $articles->links() }}
                </div>

                
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.7/quill.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/xsec1m6agomkjknsjj243db2ngw6efbia80c0g83l416qykj/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    
    {{-- @vite("resources/js/dashboard/articles.js") --}}

    <script src="{{ asset("js/dashboard/articles.js") }}"></script>
    
</body>
</html>