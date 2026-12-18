<section>
    <div class="mb-4">
        <h5 class="fw-bold text-dark">Changer le mot de passe</h5>
        <p class="text-muted mb-0">
            Utilisez un mot de passe d'au moins 12 caractères avec majuscules,
            minuscules, chiffres et symboles.
        </p>
    </div>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="update_password_current_password" class="form-label">
                Mot de passe actuel
            </label>

            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                autocomplete="current-password"
                required
            >

            @error('current_password', 'updatePassword')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="update_password_password" class="form-label">
                Nouveau mot de passe
            </label>

            <input
                id="update_password_password"
                name="password"
                type="password"
                class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                autocomplete="new-password"
                required
            >

            @error('password', 'updatePassword')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="update_password_password_confirmation" class="form-label">
                Confirmer le nouveau mot de passe
            </label>

            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="form-control"
                autocomplete="new-password"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-shield-lock me-1"></i>
            Modifier le mot de passe
        </button>

        @if (session('status') === 'password-updated')
            <div class="alert alert-success mt-3 mb-0">
                Mot de passe modifié avec succès.
            </div>
        @endif
    </form>
</section>