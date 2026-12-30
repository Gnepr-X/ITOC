@extends('layouts.app')

@section('title', 'Nouveau département')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-1">Nouveau département</h5>
        <small class="text-muted">Enregistrer un nouveau département</small>
    </div>
    <a href="{{ route('departments.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('departments.store') }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-8">
                    <label for="nom" class="form-label">Nom du département <span class="text-danger">*</span></label>
                    <input type="text" name="nom" id="nom"
                           class="form-control @error('nom') is-invalid @enderror"
                           value="{{ old('nom') }}" required maxlength="255"
                           placeholder="Ex. Direction des ressources humaines">
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="code" class="form-label">Code <span class="text-danger">*</span></label>
                    <input type="text" name="code" id="code"
                           class="form-control @error('code') is-invalid @enderror"
                           value="{{ old('code') }}" required maxlength="20"
                           placeholder="Ex. DRH">
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Lettres, chiffres, tirets et underscores.</small>
                </div>

                <div class="col-12">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" rows="4"
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="Description facultative du département">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('departments.index') }}" class="btn btn-light">Annuler</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

@endsection