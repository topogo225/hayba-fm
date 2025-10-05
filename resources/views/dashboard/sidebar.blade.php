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
                <a href="{{ route("dashboard.audios.index") }}" class="nav-link {{ request()->routeIs("dashboard.audios") ? "active" : "" }}">
                    <i class="fas fa-microphone-alt"></i>
                    Podcasts
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route("dashboard.videos.index") }}" class="nav-link {{ request()->routeIs("dashboard.videos") ? "active" : "" }}">
                    <i class="fas fa-video"></i>
                    Contenus Vidéo
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route("dashboard.articles.index") }}" class="nav-link {{ request()->routeIs("dashboard.articles.index") ? "active" : "" }}">
                    <i class="fas fa-newspaper"></i>
                    Articles
                </a>
            </div>
        </div>

        @if (Auth::user()->role === "admin")
        <div class="nav-section">
            <div class="nav-section-title">Publicité & Partenariats</div>
                <div class="nav-item">
                    <a href="{{ route("dashboard.partenaires.index") }}" class="nav-link {{ request()->routeIs("dashboard.partenaires") ? "active" : "" }}">
                        <i class="fas fa-handshake"></i>
                        Partenaires
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="{{ route("dashboard.publicites.index") }}" class="nav-link {{ request()->routeIs("dashboard.publicites") ? "active" : "" }}">
                        <i class="fas fa-bullhorn"></i>
                        Campagnes Publicitaires
                    </a>
                </div>
            </div>
        @endif

        <div class="nav-section">
            <div class="nav-section-title">Monétisation</div>
            @if (Auth::user()->role === "admin")
                <div class="nav-item">
                    <a href="{{ route("dashboard.abonnements") }}" class="nav-link {{ request()->routeIs("dashboard.abonnements") ? "active" : ""}}">
                        <i class="fas fa-crown"></i>
                        Abonnements
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route("dashboard.dons") }}" class="nav-link {{ request()->routeIs("dashboard.dons") ? "active" : ""}}">
                        <i class="fas fa-donate"></i>
                        Dons
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route("dashboard.historique") }}" class="nav-link {{ request()->routeIs("dashboard.historique") ? "active" : "" }}">
                        <i class="fas fa-file-invoice-dollar"></i>
                        Historique Paiements
                    </a>
                </div>
            @endif
            <div class="nav-item">
                <a href="{{ route('dashboard.sondage.index') }}" class="nav-link {{ request()->routeIs("dashboard.sondage") ? "active" : "" }}">
                    <i class="fa-solid fa-list-check"></i>
                    Sondage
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