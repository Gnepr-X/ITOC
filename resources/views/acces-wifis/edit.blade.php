@extends('layouts.app')

@section('title', 'Modifier un équipement réseau')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-10">

```
    <div class="card shadow-sm">

        <div class="card-header fw-semibold">
            <i class="bi bi-pencil-square me-2"></i>
            Modifier l'équipement réseau

            <span class="badge bg-secondary ms-2">
                {{ $accesWifi->type_equipement }}
            </span>
        </div>

        <div class="card-body">

            <form method="POST"
                  action="{{ route('acces-wifis.update', $accesWifi) }}">

                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- SITE --}}
                    <div class="col-md-6">
                        <label class="form-label fw-medium">
                            Site <span class="text-danger">*</span>
                        </label>

                        <select name="site_id"
                                class="form-select @error('site_id') is-invalid @enderror"
                                required>

                            @foreach($sites as $site)
                                <option value="{{ $site->id }}"
                                    {{ old('site_id', $accesWifi->site_id) == $site->id ? 'selected' : '' }}>
                                    {{ $site->nom }} — {{ $site->ville }}
                                </option>
                            @endforeach

                        </select>

                        @error('site_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- TYPE --}}
                    <div class="col-md-6">

                        <label class="form-label fw-medium">
                            Type d'équipement *
                        </label>

                        <select name="type_equipement"
                                id="type_equipement"
                                class="form-select @error('type_equipement') is-invalid @enderror"
                                required>

                            <option value="BOX"
                                {{ old('type_equipement', $accesWifi->type_equipement) == 'BOX' ? 'selected' : '' }}>
                                BOX Internet
                            </option>

                            <option value="VSAT"
                                {{ old('type_equipement', $accesWifi->type_equipement) == 'VSAT' ? 'selected' : '' }}>
                                VSAT Orange
                            </option>

                            <option value="POINT_ACCES"
                                {{ old('type_equipement', $accesWifi->type_equipement) == 'POINT_ACCES' ? 'selected' : '' }}>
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
                            Opérateur *
                        </label>

                        <select name="operateur"
                                id="operateur"
                                class="form-select"
                                required>

                            @foreach(['ORANGE', 'MTN', 'AUTRE'] as $op)
                                <option value="{{ $op }}"
                                    {{ old('operateur', $accesWifi->operateur) == $op ? 'selected' : '' }}>
                                    {{ $op }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    {{-- STATUT --}}
                    <div class="col-md-4">

                        <label class="form-label fw-medium">
                            Statut *
                        </label>

                        <select name="statut" class="form-select" required>

                            <option value="actif"
                                {{ old('statut', $accesWifi->statut) == 'actif' ? 'selected' : '' }}>
                                Actif
                            </option>

                            <option value="inactif"
                                {{ old('statut', $accesWifi->statut) == 'inactif' ? 'selected' : '' }}>
                                Inactif
                            </option>

                        </select>

                    </div>

                    {{-- NOM --}}
                    <div class="col-md-4">

                        <label class="form-label fw-medium">
                            Nom de l'équipement *
                        </label>

                        <input type="text"
                               name="nom_box"
                               class="form-control @error('nom_box') is-invalid @enderror"
                               value="{{ old('nom_box', $accesWifi->nom_box) }}"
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

                        <input type="text"
                               name="ssid"
                               class="form-control @error('ssid') is-invalid @enderror"
                               value="{{ old('ssid', $accesWifi->ssid) }}"
                               required>

                        @error('ssid')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- MOT DE PASSE --}}
                    <div class="col-md-6">

                        <label class="form-label fw-medium">
                            Nouveau mot de passe Wi-Fi
                        </label>

                        <div class="input-group">

                            <input type="password"
                                   name="mot_de_passe"
                                   id="mot_de_passe"
                                   class="form-control @error('mot_de_passe') is-invalid @enderror"
                                   placeholder="Laisser vide pour conserver l'ancien">

                            <button type="button"
                                    class="btn btn-outline-secondary"
                                    onclick="togglePwd()">

                                <i class="bi bi-eye" id="eyeIcon"></i>

                            </button>

                        </div>

                        @error('mot_de_passe')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Le mot de passe actuel ne sera pas affiché.
                        </small>

                    </div>

                    {{-- DATE --}}
                    <div class="col-md-4">

                        <label class="form-label fw-medium">
                            Date d'installation
                        </label>

                        <input type="date"
                               name="date_installation"
                               class="form-control"
                               value="{{ old('date_installation', $accesWifi->date_installation?->format('Y-m-d')) }}">

                    </div>

                    {{-- IP --}}
                    <div class="col-md-4">

                        <label class="form-label fw-medium">
                            Adresse IP
                        </label>

                        <input type="text"
                               name="adresse_ip"
                               class="form-control"
                               value="{{ old('adresse_ip', $accesWifi->adresse_ip) }}"
                               placeholder="192.168.1.1">

                    </div>

                    {{-- MAC --}}
                    <div class="col-md-4">

                        <label class="form-label fw-medium">
                            Adresse MAC
                        </label>

                        <input type="text"
                               name="adresse_mac"
                               class="form-control"
                               value="{{ old('adresse_mac', $accesWifi->adresse_mac) }}"
                               placeholder="AA:BB:CC:DD:EE:FF">

                    </div>

                    {{-- NOTES --}}
                    <div class="col-12">

                        <label class="form-label fw-medium">
                            Observations
                        </label>

                        <textarea name="notes"
                                  class="form-control"
                                  rows="3">{{ old('notes', $accesWifi->notes) }}</textarea>

                    </div>

                </div>

                <hr>

                <div class="alert alert-info small">
                    <i class="bi bi-info-circle-fill me-2"></i>

                    Les BOX et VSAT sont comptabilisés comme accès Internet.
                    Les points d'accès internes sont indépendants.
                </div>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('acces-wifis.index') }}"
                       class="btn btn-outline-secondary">
                        Annuler
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>
                        Enregistrer les modifications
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

// Ajustement automatique de l'opérateur.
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