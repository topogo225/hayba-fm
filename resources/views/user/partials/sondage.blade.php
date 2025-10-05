@if (auth()->id() && auth()->user()->role !== "admin")
    <div class="sidebar-widget">
        <h3 class="widget-title"><i class="fas fa-poll"></i> Derniers sondages</h3>

        @guest
            @if (!empty($sondagesRecents))
                <div class="alert alert-warning">Connectez-vous pour participer au sondage !</div>
            @endif
        @endguest

        @auth
            
            <div class="list-group list-group-flush">
                @forelse ($sondagesRecents ?? App\Models\Sondage::latest()->take(4)->get() as $sondage)
                    @if ($sondage->actif == true)
                        <form method="POST" action="{{ route('user.sondage', ['slug' => $sondage->slug ?? Str::slug($sondage->titre)]) }}" class="list-group-item list-group-item-action text-start">
                            <input type="hidden" name="sondage_id" value="{{ $sondage->id }}">
                            @csrf
                            <div class="d-flex w-100 justify-content-between align-items-start">
                                <h6 class="mb-1">{{ Str::limit($sondage->titre, 40) }}</h6>
                                <div class="d-flex flex-column align-items-end">
                                    <small class="text-muted">{{ $sondage->created_at->diffForHumans() }}</small>
                                    @if($sondage->actif && $sondage->date_fin && now()->lte($sondage->date_fin))
                                        <span class="badge bg-success mt-1">En cours</span>
                                    @else
                                        <span class="badge bg-secondary mt-1">Terminé</span>
                                    @endif
                                </div>
                            </div>
                            
                            <p class="mb-1 small text-muted">
                                {!! Str::limit(strip_tags($sondage->description), 60, '...') !!}
                            </p>

                            <ul>
                                <li>
                                    {{ $sondage->option1 }}
                                    <input type="radio" name="choice" value="{{ $sondage->option1 }}">
                                </li>
                                <li>
                                    {{ $sondage->option2 }}
                                    <input type="radio" name="choice" value="{{ $sondage->option2 }}">
                                </li>
                                @if (!empty($sondage->option3))
                                    <li>
                                        {{ $sondage->option3 }}
                                        <input type="radio" name="choice" value="{{ $sondage->option3 }}">
                                    </li>
                                @endif

                                @if (!empty($sondage->option4))
                                    <li>
                                        {{ $sondage->option4 }}
                                        <input type="radio" name="choice" value="{{ $sondage->option4 }}">
                                    </li>
                                @endif
                            </ul>
                            
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <small class="text-muted">
                                    <i class="fas fa-calendar-alt me-1"></i>
                                    Fin: {{ $sondage->date_fin ? $sondage->date_fin->format('d/m/Y H:i:s') : 'Non définie' }}
                                </small>
                            </div>
                            <button type="submit">Envoyer</button>
                        </form>
                    @endif
                @empty
                    <div class="list-group-item">
                        <p class="mb-0 text-muted text-center">
                            <i class="fas fa-inbox"></i> Aucun sondage disponible
                        </p>
                    </div>
                @endforelse
            </div>
            
        @endauth
        
    </div>
    @else
    <div class="alert alert-warning">Connectez vous pour profiter pleinenemnt et participer aux sondage.</div>
@endif