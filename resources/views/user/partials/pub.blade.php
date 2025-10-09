@if(isset($pub))
    {{-- Pub dynamique depuis la base --}}
    <div class="banner-ad w-100 my-4" style="background: linear-gradient(90deg, #667eea 0%, #3498db 100%); color: white; padding: 40px 20px; border-radius: 10px; min-height: 350px;">
        <div class="container h-100 d-flex flex-column justify-content-center align-items-center text-center">
            <i class="fas fa-bullhorn mb-3" style="font-size: 3rem; opacity: 0.6;"></i>
            <h4 class="fw-bold mb-2">{{ $pub->titre }}</h4>
            <p class="mb-3" style="opacity: 0.85;">
                {!! Str::limit(strip_tags($pub->description), 100, '...') !!}
            </p>
            @if($pub->fichier)
                <img src="{{ asset('storage/' . $pub->fichier) }}" alt="{{ $pub->titre }}" class="img-fluid mb-3" style="max-height: 250px; width: 100%; object-fit: cover">
            @endif
            {{-- <a href="{{ route('user.publicites') }}" class="btn btn-outline-light btn-sm fw-bold px-4">En savoir plus</a> --}}
        </div>
    </div>
@else
    {{-- Bloc pub par défaut --}}
    <div class="banner-ad w-100 my-4" style="background: linear-gradient(90deg, #667eea 0%, #3498db 100%); color: white; padding: 40px 20px; border-radius: 10px; min-height: 350px;">
        <div class="container h-100 d-flex flex-column justify-content-center align-items-center text-center">
            <i class="fas fa-bullhorn mb-3" style="font-size: 3rem; opacity: 0.6;"></i>
            <h4 class="fw-bold mb-2">Annonce sponsorisée</h4>
            <p class="mb-3" style="opacity: 0.85;">Profitez de nos offres exclusives pour les entreprises locales. Visibilité garantie, audience ciblée.</p>
            <a href="{{ route('user.publicites') }}" class="btn btn-outline-light btn-sm fw-bold px-4">En savoir plus</a>
        </div>
    </div>
@endif
