<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Commentaires - Hayba FM</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- @vite("resources/css/dashboard/comments.css") --}}

    <link rel="stylesheet" href="{{ asset('css/dashboard/comments.css') }}">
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
                <h1 class="page-title">Gestion des Commentaires</h1>
            </div>

            @include("dashboard.link")

        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Statistics Cards -->
            <div class="row stats-row fade-in">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-card">
                        <div class="stat-icon total">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div class="stat-value">{{ $allCommentsCount }}</div>
                        <div class="stat-label">Total Commentaires</div>
                    </div>
                </div>
            </div>

            <!-- Comments Section -->
            <div class="comments-section fade-in">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-list"></i>
                        Liste des Commentaires
                    </h3>
                </div>

                @forelse ($allComments as $comment)
                    <div class="comments-list">

                        <div class="comment-card">
                            <div class="comment-header">
                                <div class="comment-author">
                                    <div class="author-avatar"></div>
                                    <div class="author-info">
                                        <h6>{{ $comment->client->user->nom . $comment->client->user->prenom }}</h6>
                                        <div class="comment-meta">
                                            <i class="fas fa-calendar"></i> {{ $comment->created_at->format('d/m/Y H:i:s') }}
                                            <span class="mx-2">•</span>
                                            <i class="fas fa-envelope"></i> {{ $comment->client->user->email }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="comment-content">
                                {{ $comment->contenu }}
                            </div>
                            <div class="comment-footer">
                                <div class="article-reference">
                                    {{-- @dd($comment) --}}
                                    <i class="fas fa-newspaper"></i> Commentaire sur : <a>"{{ $comment->article->titre }}"</a>
                                </div>
                                {{-- <div class="comment-actions">
                                    <form action="" method="post">
                                        @csrf
                                        @method("DELETE")
                                        <button class="action-btn btn-reject" title="Rejeter">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div> --}}
                            </div>
                        </div>

                    </div>
                @empty
                    <div class="alert alert-danger">Aucun commentaire trouvé</div>
                @endforelse

            </div>
        </div>
    </div>
</body>
</html>