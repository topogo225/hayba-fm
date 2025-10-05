<form id="newsletter-form" method="POST" action="{{ route('user.newsletter') }}">
    @csrf
    <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Votre adresse email" required>
        @error("email")
            <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @enderror
    </div>
    <button type="submit" class="btn btn-card w-100">S'abonner</button>
</form>