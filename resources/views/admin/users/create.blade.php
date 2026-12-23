
@extends('layouts.app')

@section('title', 'Nouvel utilisateur')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Nouvel utilisateur</h3>
            <p class="text-muted mb-0">
                Création d'un compte et attribution des droits d'accès.
            </p>
        </div>

        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
            Retour à la liste
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <div class="row">

            {{-- Informations du compte --}}
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="bi bi-person-circle me-2"></i>
                            Informations du compte
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Nom complet <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                required
                                maxlength="255"
                                placeholder="Nom et prénom">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">
                                Adresse e-mail <span class="text-danger">*</span>
                            </label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                required
                                maxlength="255"
                                placeholder="utilisateur@entreprise.ci">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">
                                Mot de passe initial <span class="text-danger">*</span>
                            </label>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                required
                                autocomplete="new-password">
                            <small class="text-muted">
                                12 caractères minimum, avec majuscules, minuscules,
                                chiffres et symboles.
                            </small>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">
                                Confirmer le mot de passe <span class="text-danger">*</span>
                            </label>
                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="form-control"
                                required
                                autocomplete="new-password">
                        </div>

                    </div>
                </div>
            </div>

            {{-- Affectation et droits --}}
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="bi bi-shield-lock me-2"></i>
                            Affectation et droits d'accès
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <label for="employee_id" class="form-label">
                                Employé associé
                            </label>

                            <select
                                name="employee_id"
                                id="employee_id"
                                class="form-select @error('employee_id') is-invalid @enderror">

                                <option value="">Aucun employé associé</option>

                                @foreach($employees as $employee)
                                    <option
                                        value="{{ $employee->id }}"
                                        {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->matricule }} -
                                        {{ $employee->nom_complet }}
                                    </option>
                                @endforeach
                            </select>

                            <small class="text-muted">
                                Seuls les employés actifs sans compte utilisateur sont proposés.
                            </small>

                            @error('employee_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">
                                Rôle utilisateur <span class="text-danger">*</span>
                            </label>

                            <select
                                name="role"
                                id="role"
                                class="form-select @error('role') is-invalid @enderror"
                                required>

                                <option value="">Sélectionner un rôle</option>

                                @foreach($roles as $role)
                                    <option
                                        value="{{ $role }}"
                                        {{ old('role') == $role ? 'selected' : '' }}>
                                        {{ $role }}
                                    </option>
                                @endforeach
                            </select>

                            <small class="text-muted">
                                Le rôle détermine les autorisations accordées au compte.
                            </small>

                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label class="form-label d-block">
                                Statut du compte
                            </label>

                            <input type="hidden" name="actif" value="0">

                            <div class="form-check form-switch">
                                <input
                                    type="checkbox"
                                    name="actif"
                                    id="actif"
                                    class="form-check-input"
                                    value="1"
                                    role="switch"
                                    {{ old('actif', '1') == '1' ? 'checked' : '' }}>

                                <label class="form-check-label" for="actif">
                                    Compte actif
                                </label>
                            </div>

                            <small class="text-muted">
                                Un compte désactivé ne pourra pas se connecter à l'application.
                            </small>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        {{-- Actions --}}
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="{{ route('admin.users.index') }}"
               class="btn btn-outline-secondary">
                Annuler
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-person-plus me-1"></i>
                Créer le compte
            </button>

        </div>

    </form>

</div>

@endsection