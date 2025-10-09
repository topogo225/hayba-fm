<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Liste des articles - Hayba FM</title>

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

    <div class="main-content">
        <div class="dashboard-content">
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
                    @include("dashboard.link")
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
                                        {!! Str::limit(strip_tags($article->description), 150, '...') !!}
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