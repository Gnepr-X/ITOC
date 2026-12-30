@extends('layouts.app')
@section('title', 'Nouvel employé / Nouvelle ressource')
@section('content')
<div class="row justify-content-center">     
    <div class="col-md-8">         
        <div class="card">             
            <div class="card-header fw-semibold">                 
                <i class="bi bi-person-plus me-2"></i>Nouvel employé / Nouvelle ressource             
            </div>

        <div class="card-body">
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-1"></i>
                L'employé et sa ressource ITSM seront créés automatiquement
                avec le même matricule.
            </div>

            <form method="POST" action="{{ route('ressources.store') }}">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-medium">Nom <span class="text-danger">*</span></label>
                        <input type="text" name="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom') }}" required>
                        @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-medium">Prénom <span class="text-danger">*</span></label>
                        <input type="text" name="prenom"
                               class="form-control @error('prenom') is-invalid @enderror"
                               value="{{ old('prenom') }}" required>
                        @error('prenom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Année de fonction <span class="text-danger">*</span></label>
                        <input type="text" name="annee_fonction"
                               class="form-control @error('annee_fonction') is-invalid @enderror"
                               value="{{ old('annee_fonction') }}"
                               placeholder="Ex : 2026"
                               maxlength="4" pattern="[0-9]{4}" required>
                        @error('annee_fonction')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Poste <span class="text-danger">*</span></label>
                        <input type="text" name="poste"
                               class="form-control @error('poste') is-invalid @enderror"
                               value="{{ old('poste') }}" required>
                        @error('poste')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Département <span class="text-danger">*</span></label>
                        <select name="department_id"
                                class="form-select @error('department_id') is-invalid @enderror" required>
                            <option value="">Sélectionner un département...</option>
                            @foreach($departements as $departement)
                                <option value="{{ $departement->id }}"  
                                    {{ old('department_id') == $departement->id ? 'selected' : '' }}>
                                    {{ $departement->code }} — {{ $departement->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-medium">Site <span class="text-danger">*</span></label>
                        <select name="site_id"
                                class="form-select @error('site_id') is-invalid @enderror" required>
                            <option value="">Sélectionner un site...</option>
                            @foreach($sites as $site)
                                <option value="{{ $site->id }}"
                                    {{ old('site_id') == $site->id ? 'selected' : '' }}>
                                    {{ $site->nom }} — {{ $site->ville }}
                                </option>
                            @endforeach
                        </select>
                        @error('site_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-medium">Email</label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="prenom.nom@entreprise.com">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-medium">Téléphone</label>
                        <input type="text" name="telephone"
                               class="form-control @error('telephone') is-invalid @enderror"
                               value="{{ old('telephone') }}"
                               placeholder="+225 07 00 00 00 00">
                        @error('telephone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-medium">Date d'embauche</label>
                        <input type="date" name="date_embauche"
                               class="form-control @error('date_embauche') is-invalid @enderror"
                               value="{{ old('date_embauche') }}">
                        @error('date_embauche')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                </div>

                <hr>

                <div class="d-flex gap-2 justify-content-end">
                    <a href="{{ route('ressources.index') }}" class="btn btn-outline-secondary">
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Créer l'employé et sa ressource
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
@endsection