<section>
    <div class="mb-4">
        <h5 class="fw-bold text-dark">Informations du compte</h5>
        <p class="text-muted mb-0">
            Modifiez le nom et l'adresse e-mail de votre compte.
        </p>
    </div>

    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label for="name" class="form-label">Nom</label>

            <input
                id="name"
                name="name"
                type="text"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
            >

            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Adresse e-mail</label>

            <input
                id="email"
                name="email"
                type="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
            >

            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="alert alert-warning">
                Votre adresse e-mail n'est pas encore vérifiée.

                <button
                    form="send-verification"
                    type="submit"
                    class="btn btn-link p-0"
                >
                    Renvoyer le lien de vérification
                </button>

                @if (session('status') === 'verification-link-sent')
                    <div class="text-success mt-2">
                        Un nouveau lien de vérification a été envoyé.
                    </div>
                @endif
            </div>
        @endif

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-1"></i>
            Enregistrer les modifications
        </button>

        @if (session('status') === 'profile-updated')
            <div class="alert alert-success mt-3 mb-0">
                Informations du compte mises à jour.
            </div>
        @endif
    </form>
</section>