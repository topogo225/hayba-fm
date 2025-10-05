<div class="sidebar-widget contribution-form">
    <h5><i class="fas fa-pencil-alt me-2"></i>Proposer un sujet</h5>
    <p class="text-muted small mb-3">
        Vous avez une information, un témoignage, une photo ou une vidéo à partager ? Soumettez votre contribution.
    </p>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <div class="alert alert-danger">{{ $error }}</div>
        @endforeach
    @endif

    <form method="POST" action="{{ route('send-contribution') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-group mb-3">
            <label for="nom" class="form-label">Votre nom *</label>
            <input type="text" name="nom" id="nom" class="form-control" placeholder="Entrez votre nom" required maxlength="255">
        </div>

        <div class="form-group mb-3">
            <label for="sujet" class="form-label">Sujet *</label>
            <input type="text" name="sujet" id="sujet" class="form-control" placeholder="Titre de votre sujet" required maxlength="255">
        </div>

        <div class="form-group mb-3">
            <label for="description" class="form-label">Description *</label>
            <textarea name="description" id="description" class="form-control" rows="4" placeholder="Décrivez brièvement votre sujet" required maxlength="2000"></textarea>
        </div>

        <div class="form-group mb-3">
            <label for="media" class="form-label">Fichiers média (photo ou vidéo)</label>
            <input type="file" name="media[]" id="media" class="form-control" accept="image/*,video/*" multiple>
            <small class="text-muted">Formats acceptés : JPG, PNG, MP4, MOV. Taille max : 20 Mo.</small>
        </div>

        <button type="submit" class="btn btn-primary w-100">Soumettre ma contribution</button>
    </form>
</div>
