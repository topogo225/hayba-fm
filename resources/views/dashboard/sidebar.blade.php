@include("dashboard.loader")

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="#" class="sidebar-brand" style="width: 100%; display:flex; align-items:center; justify-content:center">
            @if (file_exists(public_path('storage/haybalogo.png')))
                <img src="{{  asset('storage/haybalogo.png') }}" alt="Logo Hayba" style="width:150px; height:60px; object-fit:contain;">
                @else
                <i class="fas fa-broadcast-tower"></i>
            @endif
        </a>        
    </div>
    
    <nav class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-section-title">Gestion des contenus</div>
            <div class="nav-item">
                <a href="{{ route("dashboard.audios.index") }}" class="nav-link {{ request()->routeIs("dashboard.audios.index") ? "active" : "" }}">
                    <i class="fas fa-microphone-alt"></i>
                    Podcasts audio
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route("dashboard.audios.list") }}" class="nav-link {{ request()->routeIs("dashboard.audios.list") ? "active" : "" }}">
                    <i class="fa-solid fa-list"></i>
                    Liste des podcasts audio
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route("dashboard.videos.index") }}" class="nav-link {{ request()->routeIs("dashboard.videos.index") ? "active" : "" }}">
                    <i class="fas fa-video"></i>
                    Podcasts Vidéo
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route("dashboard.videos.list") }}" class="nav-link {{ request()->routeIs("dashboard.videos.list") ? "active" : "" }}">
                    <i class="fa-solid fa-table-list"></i>
                    Liste des podcasts vidéos
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route("dashboard.articles.index") }}" class="nav-link {{ request()->routeIs("dashboard.articles.index") ? "active" : "" }}">
                    <i class="fas fa-newspaper"></i>
                    Articles
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route("dashboard.articles.list") }}" class="nav-link {{ request()->routeIs("dashboard.articles.list") ? "active" : "" }}">
                    <i class="fa-solid fa-list-ol"></i>
                    Liste des articles
                </a>
            </div>
        </div>

        @if (Auth::user()->role === "admin")
        <div class="nav-section">
            <div class="nav-section-title">Publicité & Partenariats</div>
                <div class="nav-item">
                    <a href="{{ route("dashboard.partenaires.index") }}" class="nav-link {{ request()->routeIs("dashboard.partenaires.index") ? "active" : "" }}">
                        <i class="fas fa-handshake"></i>
                        Partenaires
                    </a>
                </div>

                <div class="nav-item">
                    <a href="{{ route("dashboard.partenaires.list") }}" class="nav-link {{ request()->routeIs("dashboard.partenaires.list") ? "active" : "" }}">
                        <i class="fa-solid fa-list"></i>
                        Liste des partenaires
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="{{ route("dashboard.publicites.index") }}" class="nav-link {{ request()->routeIs("dashboard.publicites.index") ? "active" : "" }}">
                        <i class="fas fa-bullhorn"></i>
                        Campagnes Publicitaires
                    </a>
                </div>

                <div class="nav-item">
                    <a href="{{ route("dashboard.publicites.list") }}" class="nav-link {{ request()->routeIs("dashboard.publicites.list") ? "active" : "" }}">
                        <i class="fa-solid fa-list"></i>
                        Liste des campagnes Publicitaires
                    </a>
                </div>
            </div>
        @endif

        <div class="nav-section">
            <div class="nav-section-title">Monétisation</div>
            @if (Auth::user()->role === "admin")
                {{-- <div class="nav-item">
                    <a href="{{ route("dashboard.abonnements") }}" class="nav-link {{ request()->routeIs("dashboard.abonnements") ? "active" : ""}}">
                        <i class="fas fa-crown"></i>
                        Abonnements
                    </a>
                </div> --}}
                <div class="nav-item">
                    <a href="{{ route("dashboard.dons") }}" class="nav-link {{ request()->routeIs("dashboard.dons") ? "active" : ""}}">
                        <i class="fas fa-donate"></i>
                        Dons
                    </a>
                </div>
                {{-- <div class="nav-item">
                    <a href="{{ route("dashboard.historique") }}" class="nav-link {{ request()->routeIs("dashboard.historique") ? "active" : "" }}">
                        <i class="fas fa-file-invoice-dollar"></i>
                        Historique Paiements
                    </a>
                </div> --}}
            @endif
            <div class="nav-item">
                <a href="{{ route('dashboard.sondage.index') }}" class="nav-link {{ request()->routeIs("dashboard.sondage.index") ? "active" : "" }}">
                    <i class="fa-solid fa-clipboard-list"></i>
                    Sondage
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('dashboard.sondage.list') }}" class="nav-link {{ request()->routeIs("dashboard.sondage.list") ? "active" : "" }}">
                    <i class="fa-solid fa-list-check"></i>
                    Liste des sondages
                </a>
            </div>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Communication</div>
            <div class="nav-item">
                <a href="{{ route("dashboard.newsletters.index") }}" class="nav-link {{ request()->routeIs("dashboard.newsletter") ? "active" : ""}}">
                    <i class="fas fa-envelope"></i>
                    Newsletter
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route("dashboard.newsletters.list") }}" class="nav-link {{ request()->routeIs("dashboard.newsletters.list") ? "active" : ""}}">
                    <i class="fa-solid fa-list-check"></i>
                    Newsletter envoyées
                </a>
            </div>
            @if (Auth::user()->role === "admin")
            <div class="nav-item">
                <a href="{{ route("dashboard.abonnes") }}" class="nav-link {{ request()->routeIs("dashboard.abonnes") ? "active" : "" }}">
                    <i class="fa-solid fa-users-rays"></i>
                    Abonnés
                </a>
            </div>
            @endif
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Audience & Communauté</div>
            @if (Auth::user()->role === "admin")
                <div class="nav-item">
                    <a href="{{ route("dashboard.users") }}" class="nav-link {{ request()->routeIs("dashboard.users") ? "active" : "" }}">
                        <i class="fas fa-users"></i>
                        Utilisateurs
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route("dashboard.employes") }}" class="nav-link {{ request()->routeIs("dashboard.employes") ? "active"  : ""}}">
                        <i class="fa-solid fa-users-gear"></i>
                        Redacteur
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route("dashboard.employes.list") }}" class="nav-link {{ request()->routeIs("dashboard.employes.list") ? "active"  : ""}}">
                        <i class="fa-solid fa-users"></i>
                        Listes des redacteurs
                    </a>
                </div>
            @endif
            <div class="nav-item">
                <a href="{{ route("dashboard.comments") }}" class="nav-link {{ request()->routeIs("dashboard.comments") ? "active" : ""}}">
                    <i class="fas fa-comments"></i>
                    Commentaires
                </a>
            </div>
        </div>

    </nav>

</div>