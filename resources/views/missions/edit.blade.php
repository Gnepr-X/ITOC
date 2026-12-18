@extends('layouts.app')

@section('title', 'Modifier une mission')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-pencil-square text-warning me-2"></i>
            Modifier la mission
        </h4>
        <p class="text-muted mb-0" style="font-size:13px;">
            Référence : <strong>{{ $mission->reference }}</strong>
        </p>
    </div>

    <a href="{{ route('missions.show', $mission->id) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Retour
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <div class="fw-bold mb-2">Veuillez corriger les erreurs suivantes :</div>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('missions.update', $mission->id) }}">
    @csrf
    @method('PUT')

    <div class="card mb-4">
        <div class="card-header">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-info-circle me-2"></i>
                Informations générales
            </h6>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-8">
                    <label for="objet" class="form-label fw-semibold">
                        Objet de la mission <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="objet"
                           id="objet"
                           class="form-control @error('objet') is-invalid @enderror"
                           value="{{ old('objet', $mission->objet) }}"
                           required>
                    @error('objet')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="site_id" class="form-label fw-semibold">
                        Site concerné <span class="text-danger">*</span>
                    </label>
                    <select name="site_id"
                            id="site_id"
                            class="form-select @error('site_id') is-invalid @enderror"
                            required>
                        <option value="">Sélectionner un site</option>
                        @foreach($sites as $site)
                            <option value="{{ $site->id }}"
                                @selected(old('site_id', $mission->site_id) == $site->id)>
                                {{ $site->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('site_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label for="description" class="form-label fw-semibold">
                        Description / Travaux à effectuer
                    </label>
                    <textarea name="description"
                              id="description"
                              rows="4"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $mission->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="demandeur_id" class="form-label fw-semibold">
                        Demandeur
                    </label>
                    <select name="demandeur_id"
                            id="demandeur_id"
                            class="form-select @error('demandeur_id') is-invalid @enderror">
                        <option value="">Sélectionner un demandeur</option>
                        @foreach($demandeurs as $demandeur)
                            <option value="{{ $demandeur->id }}"
                                @selected(old('demandeur_id', $mission->demandeur_id) == $demandeur->id)>
                                {{ $demandeur->nom }} {{ $demandeur->prenom }}
                                — {{ $demandeur->matricule }}
                            </option>
                        @endforeach
                    </select>
                    @error('demandeur_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="moyen_transport" class="form-label fw-semibold">
                        Moyen de transport
                    </label>
                    <select name="moyen_transport"
                            id="moyen_transport"
                            class="form-select @error('moyen_transport') is-invalid @enderror">
                        <option value="">Sélectionner</option>
                        @foreach (['Véhicule de service', 'Véhicule personnel', 'Transport en commun', 'Moto', 'Autre'] as $transport)
                            <option value="{{ $transport }}"
                                @selected(old('moyen_transport', $mission->moyen_transport) == $transport)>
                                {{ $transport }}
                            </option>
                        @endforeach
                    </select>
                    @error('moyen_transport')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-calendar-event me-2"></i>
                Période de la mission
            </h6>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-6">
                    <label for="date_depart" class="form-label fw-semibold">
                        Date de départ <span class="text-danger">*</span>
                    </label>
                    <input type="date"
                           name="date_depart"
                           id="date_depart"
                           class="form-control @error('date_depart') is-invalid @enderror"
                           value="{{ old('date_depart', $mission->date_depart?->format('Y-m-d')) }}"
                           required>
                    @error('date_depart')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="date_retour_prevue" class="form-label fw-semibold">
                        Date de retour prévue <span class="text-danger">*</span>
                    </label>
                    <input type="date"
                           name="date_retour_prevue"
                           id="date_retour_prevue"
                           class="form-control @error('date_retour_prevue') is-invalid @enderror"
                           value="{{ old('date_retour_prevue', $mission->date_retour_prevue?->format('Y-m-d')) }}"
                           required>
                    @error('date_retour_prevue')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-people me-2"></i>
                Affectation des techniciens
            </h6>
        </div>

        <div class="card-body">

            @php
                $techniciensSelectionnes = old(
                    'technicien_ids',
                    $mission->techniciens->pluck('id')->toArray()
                );
            @endphp

            <label for="technicien_ids" class="form-label fw-semibold">
                Techniciens affectés <span class="text-danger">*</span>
            </label>

            <select name="technicien_ids[]"
                    id="technicien_ids"
                    class="form-select @error('technicien_ids') is-invalid @enderror @error('technicien_ids.*') is-invalid @enderror"
                    multiple
                    size="8"
                    required>
                @foreach($techniciens as $technicien)
                    <option value="{{ $technicien->id }}"
                        @selected(in_array($technicien->id, $techniciensSelectionnes))>
                        {{ $technicien->nom }} {{ $technicien->prenom }}
                        — {{ $technicien->matricule }}
                        @if($technicien->site)
                            ({{ $technicien->site->nom }})
                        @endif
                    </option>
                @endforeach
            </select>

            <small class="text-muted d-block mt-2">
                Maintenez la touche Ctrl (ou Cmd sur Mac) pour sélectionner plusieurs techniciens.
            </small>

            @error('technicien_ids')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            @error('technicien_ids.*')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mb-4">
        <a href="{{ route('missions.show', $mission->id) }}" class="btn btn-light border">
            Annuler
        </a>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-1"></i>
            Enregistrer les modifications
        </button>
    </div>

</form>

@endsection