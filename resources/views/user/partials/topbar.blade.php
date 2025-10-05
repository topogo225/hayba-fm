{{-- <div class="top-bar d-none d-md-block">
    <div class="container">
        <div class="d-flex flex-column align-items-center text-center gap-2">
    
        <div>
            <a href="#"><i class="fas fa-phone-alt me-1"></i> +225 00 00 00 00</a>
            <a href="#"><i class="fas fa-envelope me-1"></i> contact@haybafm.ci</a>
        </div>

        <!-- Bloc navigation -->
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('user.publicites') }}" class="btn btn-link">Publicité</a>

            @guest
                <a href="{{ route('login') }}" class="btn btn-link">Connexion</a>
            @endguest

            @auth
                <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Voulez-vous vous déconnecter ?')">
                    @csrf
                    <button class="btn btn-primary">Se déconnecter</button>
                </form>
            @endauth
        </div>

    </div>

    </div>
</div> --}}

<div class="top-bar d-none d-md-block">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <a href="#"><i class="fas fa-phone-alt me-1"></i> +269 366 89 33</a>
                <a href="#"><i class="fas fa-envelope me-1"></i> radiohayba@gmail.com</a>
            </div>
            <div>
            
            @guest
                <a href="{{ route('login') }}" class="btn btn-link">Connexion</a>
            @endguest

            @auth
                <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Voulez-vous vous déconnecter ?')">
                    @csrf
                    <button class="btn btn-primary">Se déconnecter</button>

                    &nbsp; &nbsp; &nbsp;

                    @if (auth()->user()->role === "admin")
                        <a href="{{ route('dashboard.articles.index') }}" class="btn btn-secondary">Administration</a>
                    @endif

                </form>
            @endauth

            </div>
        </div>
    </div>
</div>