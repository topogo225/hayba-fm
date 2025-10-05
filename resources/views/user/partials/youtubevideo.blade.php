<div class="text-center py-3">

    <div class="row">
        @forelse ($youtubevideos as $video)
            <div class="col-12 mb-4">
                <div class="card h-100">
                    <div class="position-relative">
                        <a href="https://www.youtube.com/watch?v={{ $video->youtube_id }}" target="_blank">
                            <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" class="card-img-top">
                            <div class="position-absolute top-50 start-50 translate-middle">
                                <div class="bg-danger rounded-circle p-2">
                                    <i class="fas fa-play text-white"></i>
                                </div>
                            </div>
                        </a>
                        <div class="position-absolute bottom-0 end-0 m-1">
                            <small class="bg-dark text-white px-1 rounded">YouTube</small>
                        </div>
                    </div>
                    <div class="card-body">
                        <h6 class="card-title">
                            {{ Str::limit($video->title, 50, '...') }}
                        </h6>
                        <small class="text-muted">{{ \Carbon\Carbon::parse($video->published_at)->format('d M Y') }}</small>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-warning">Aucune vidéo YouTube trouvée</div>
        @endforelse
    </div>

</div>