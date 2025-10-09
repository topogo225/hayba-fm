<link rel="stylesheet" href="{{ asset('css/translate.css') }}">

{{-- @vite("resources/css/translate.css") --}}

<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('user.index') }}">
            @if (file_exists(public_path('storage/haybalogo.png')))
                <img src="{{  asset('storage/haybalogo.png') }}" alt="Logo Hayba" style="width:150px; height:60px; object-fit:contain;">
            @else
                <i class="fas fa-broadcast-tower"></i>
            @endif
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs("user.index") ? "active" : "" }}" href="{{ route('user.index') }}"><i class="fa-solid fa-house"></i></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs("user.actualites") ? "active" : "" }}" href="{{ route('user.actualites') }}">Actualités</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link {{ request()->routeIs("user.podcasts.*") ? "active" : "" }}" 
                       href="#" 
                       id="navbarDropdown" 
                       role="button" 
                       data-bs-toggle="dropdown" 
                       aria-expanded="false">
                        Podcasts
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li>
                            <a class="dropdown-item {{ request()->routeIs("user.podcasts.audio") ? "active" : "" }}" 
                               href="{{ route('user.podcasts.audio') }}">
                                Podcasts audio
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ request()->routeIs("user.podcasts.video") ? "active" : "" }}" 
                               href="{{ route('user.podcasts.video') }}">
                                Podcasts vidéo
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs("user.publicites") ? "active" : "" }}" href="{{ route("user.publicites") }}">Publicités</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs("user.about") ? "active" : "" }}" href="{{ route("user.about") }}">À propos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs("user.search") ? "active" : "" }}" href="{{ route("user.search") }}"><i class="fa-solid fa-magnifying-glass"></i></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs("user-contact.index") ? "active" : "" }}" href="{{ route("user-contact.index") }}">Nous contactez</a>
                </li>
                
            </ul>
            <a class="nav-link fw-bold text-white bg-primary px-3 py-2 rounded {{ request()->routeIs('user.dons') ? 'active' : '' }}" href="{{ route('user.dons') }}" style="color: #fff">
                Soutenir
            </a>

            {{-- Widget Google Translate intégré --}}
            <li class="nav-item nav-link">
                <div id="google_translate_element" class="translate-widget"></div>
            </li>

        </div>
    </div>
</nav>

<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'fr',
            includedLanguages: 'en,fr,sw,ar',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE
        }, 'google_translate_element');
    }
</script>

<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>