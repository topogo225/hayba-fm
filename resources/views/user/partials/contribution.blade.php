<link rel="stylesheet" href="{{ asset('css/user/contribution.css') }}">

{{-- @vite("resources/css/user/contribution.css") --}}

<div class="participation-section">
    <div class="section-header">
        <h2 class="section-title">Participations du Public</h2>
        <span class="badge bg-primary" id="participationCount">{{ $contributionsCount }} contributions</span>
    </div>

    <div class="row" id="participationsGrid">
        @forelse ($contributions as $contribution)
            <div class="col-md-6 col-lg-4">
                <div class="card">
                    @php
                        $media = json_decode($contribution->media_paths, true);
                        $firstMedia = $media[0] ?? null;
                    @endphp

                    @if($firstMedia)
                        @if(Str::endsWith($firstMedia, ['jpg','jpeg','png']))
                            <img src="{{ asset('storage/' . $firstMedia) }}" class="card-media" alt="{{ $contribution->sujet }}">
                        @elseif(Str::endsWith($firstMedia, ['mp4','mov']))
                            <video controls class="card-media">
                                <source src="{{ asset('storage/' . $firstMedia) }}" type="video/mp4">
                            </video>
                        @endif
                    @else
                        <div class="card-media bg-light d-flex align-items-center justify-content-center" style="height: 200px; border-radius: 4px;">
                            <div class="text-center text-muted">
                                <i class="fas fa-user-edit fa-2x mb-2"></i><br>
                                <small>Aucune photo ou vidéo fournie</small>
                            </div>
                        </div>
                    @endif

                    <div class="card-body">
                        <span class="card-badge public">{{ $contribution->sujet }}</span>
                        <h5 class="card-title">{{ $contribution->sujet }}</h5>
                        <p class="card-text">{{ $contribution->description }}</p>

                        <div class="card-meta">
                            <div class="author-info">
                                <span>{{ $contribution->nom }}</span>
                            </div>
                            <div>
                                <span><i class="far fa-clock me-1"></i> {{ $contribution->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="alert alert-danger">Aucune contribution trouvée</div>
        @endforelse
    </div>
</div>