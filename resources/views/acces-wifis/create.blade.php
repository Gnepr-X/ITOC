@extends('layouts.app')

@section('title', 'Nouvel équipement réseau')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-10">

```
    <div class="card shadow-sm">

        <div class="card-header fw-semibold">
            <i class="bi bi-router me-2"></i>
            Nouvel équipement réseau
        </div>

        <div class="card-body">

            <form method="POST" action="{{ route('acces-wifis.store') }}">
                @csrf

                <div class="row g-3">

                    {{-- SITE --}}
                    <div class="col-md-6">
                        <label class="form-label fw-medium">
                            Site <span class="text-danger">*</span>
                        </label>

                        <select name="site_id"
                            class="form-select @error('site_id') is-invalid @enderror"
                            required>

                            <option value="">Sélectionner un site...</option>

                            @foreach($sites as $site)
                                <option value="{{ $site->id }}"
                                    {{ old('site_id') == $site->id ? 'selected' : '' }}>
                                    {{ $site->nom }} — {{ $site->ville }}
                                </option>
                            @endforeach

                        </select>

                        @error('site_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- TYPE EQUIPEMENT --}}
                    <div class="col-md-6">

                        <label class="form-label fw-medium">
                            Type d'équipement <span class="text-danger">*</span>
                        </label>

                        <select name="type_equipement" id="type_equipement"
                            class="form-select @error('type_equipement') is-invalid @enderror"
                            required>

                            <option value="">Choisir un type...</option>

                            <option value="BOX"
                                {{ old('type_equipement', 'BOX') == 'BOX' ? 'selected' : '' }}>
                                BOX Internet
                            </option>

                            <option value="VSAT"
                                {{ old('type_equipement') == 'VSAT' ? 'selected' : '' }}>
                                VSAT Orange
                            </option>

                            <option value="POINT_ACCES"
                                {{ old('type_equipement') == 'POINT_ACCES' ? 'selected' : '' }}>
                                Point d'accès Wi-Fi interne
                            </option>

                        </select>

                        @error('type_equipement')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- OPERATEUR --}}
                    <div class="col-md-4">

                        <label class="form-label fw-medium">
                            Opérateur <span class="text-danger">*</span>
                        </label>

                        <select name="operateur" id="operateur"
                            class="form-select" required>

                            <option value="">Choisir...</option>

                            <option value="ORANGE"
                                {{ old('operateur') == 'ORANGE' ? 'selected' : '' }}>
                                ORANGE
                            </option>

                            <option value="MTN"
                                {{ old('operateur') == 'MTN' ? 'selected' : '' }}>
                                MTN
                            </option>

                            <option value="AUTRE"
                                {{ old('operateur') == 'AUTRE' ? 'selected' : '' }}>
                                AUTRE
                            </option>

                        </select>
                    </div>

                    {{-- STATUT --}}
                    <div class="col-md-4">

                        <label class="form-label fw-medium">Statut</label>

                        <select name="statut" class="form-select" required>
                            <option value="actif"
                                {{ old('statut', 'actif') == 'actif' ? 'selected' : '' }}>
                                Actif
                            </option>

                            <option value="inactif"
                                {{ old('statut') == 'inactif' ? 'selected' : '' }}>
                                Inactif
                            </option>
                        </select>

                    </div>

                    {{-- NOM --}}
                    <div class="col-md-4">

                        <label class="form-label fw-medium">
                            Nom de l'équipement *
                        </label>

                        <input type="text" name="nom_box"
                            class="form-control @error('nom_box') is-invalid @enderror"
                            value="{{ old('nom_box') }}"
                            placeholder="Ex : VSAT ORANGE HERMANKONO"
                            required>

                        @error('nom_box')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- SSID --}}
                    <div class="col-md-6">

                        <label class="form-label fw-medium">
                            SSID / Nom du réseau *
                        </label>

                        <input type="text" name="ssid"
                            class="form-control @error('ssid') is-invalid @enderror"
                            value="{{ old('ssid') }}"
                            placeholder="Ex : LEAN DISTRIBUTION"
                            required>

                        @error('ssid')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- MOT DE PASSE --}}
                    <div class="col-md-6">

                        <label class="form-label fw-medium">
                            Mot de passe Wi-Fi *
                        </label>

                        <div class="input-group">

                            <input type="password"
                                name="mot_de_passe"
                                id="mot_de_passe"
                                class="form-control @error('mot_de_passe') is-invalid @enderror"
                                required>

                            <button type="button"
                                class="btn btn-outline-secondary"
                                onclick="togglePwd()">

                                <i class="bi bi-eye" id="eyeIcon"></i>

                            </button>

                        </div>

                        @error('mot_de_passe')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- DATE --}}
                    <div class="col-md-4">

                        <label class="form-label fw-medium">
                            Date d'installation
                        </label>

                        <input type="date"
                            name="date_installation"
                            class="form-control"
                            value="{{ old('date_installation') }}">

                    </div>

                    {{-- IP --}}
                    <div class="col-md-4">

                        <label class="form-label fw-medium">Adresse IP</label>

                        <input type="text"
                            name="adresse_ip"
                            class="form-control"
                            value="{{ old('adresse_ip') }}"
                            placeholder="192.168.1.1">

                    </div>

                    {{-- MAC --}}
                    <div class="col-md-4">

                        <label class="form-label fw-medium">Adresse MAC</label>

                        <input type="text"
                            name="adresse_mac"
                            class="form-control"
                            value="{{ old('adresse_mac') }}"
                            placeholder="AA:BB:CC:DD:EE:FF">

                    </div>

                    {{-- NOTES --}}
                    <div class="col-12">

                        <label class="form-label fw-medium">Observations</label>

                        <textarea name="notes"
                            class="form-control"
                            rows="3"
                            placeholder="Informations techniques, emplacement, contrat, observations...">{{ old('notes') }}</textarea>

                    </div>

                </div>

                <hr>

                <div class="alert alert-info small">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    Les BOX et VSAT constituent les accès Internet.
                    Les points d'accès Wi-Fi internes sont gérés séparément
                    et ne sont pas concernés par la limite de deux accès Internet par site.
                </div>

                <div class="alert alert-warning small">
                    <i class="bi bi-shield-lock-fill me-2"></i>
                    Les informations de connexion doivent rester confidentielles.
                </div>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('acces-wifis.index') }}"
                        class="btn btn-outline-secondary">
                        Annuler
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>
                        Enregistrer
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>
```

</div>

@push('scripts')

<script>
function togglePwd() {
    const input = document.getElementById('mot_de_passe');
    const icon = document.getElementById('eyeIcon');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}

// Gestion automatique de l'opérateur selon le type.
document.getElementById('type_equipement').addEventListener('change', function () {
    const operateur = document.getElementById('operateur');

    if (this.value === 'VSAT') {
        operateur.value = 'ORANGE';
    }

    if (this.value === 'POINT_ACCES') {
        operateur.value = 'AUTRE';
    }
});
</script>

@endpush

@endsection
