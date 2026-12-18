@extends('layouts.app')

@section('title', 'Fiche caméra')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-1">
            <i class="bi bi-camera-video me-2"></i>
            Fiche caméra
        </h5>
        <small class="text-muted">{{ $camera->reference }}</small>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('cameras.index') }}"
           class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>

        @can('cameras.update')
            <a href="{{ route('cameras.edit', $camera) }}"
               class="btn btn-primary btn-sm">
                <i class="bi bi-pencil me-1"></i> Modifier
            </a>
        @endcan
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold">
        Informations de la caméra
    </div>

    <div class="card-body">
        <div class="row g-4">

            <div class="col-md-6">
                <small class="text-muted">Référence</small>
                <div class="fw-semibold">{{ $camera->reference }}</div>
            </div>

            <div class="col-md-6">
                <small class="text-muted">Site</small>
                <div class="fw-semibold">
                    {{ $camera->site->nom ?? 'Non renseigné' }}
                </div>
            </div>

            <div class="col-md-6">
                <small class="text-muted">Marque</small>
                <div>{{ $camera->marque ?? 'Non renseignée' }}</div>
            </div>

            <div class="col-md-6">
                <small class="text-muted">Modèle</small>
                <div>{{ $camera->modele ?? 'Non renseigné' }}</div>
            </div>

            <div class="col-md-6">
                <small class="text-muted">Emplacement</small>
                <div>{{ $camera->emplacement }}</div>
            </div>

            <div class="col-md-6">
                <small class="text-muted">Adresse IP</small>
                <div>
                    {{ $camera->adresse_ip ?? 'Non renseignée' }}
                </div>
            </div>

            <div class="col-md-6">
                <small class="text-muted">Date d'installation</small>
                <div>
                    {{ $camera->date_installation?->format('d/m/Y') ?? 'Non renseignée' }}
                </div>
            </div>

            <div class="col-md-6">
                <small class="text-muted">Statut</small>
                <div>
                    <span class="badge bg-{{ $camera->statut_badge }}">
                        {{ ucfirst(str_replace('_', ' ', $camera->statut)) }}
                    </span>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection