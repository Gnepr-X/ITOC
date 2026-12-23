@extends('layouts.app')

@section('title', 'Restitution — '.$restitution->attribution->numero_fiche)

@section('content')

@php
    $attribution = $restitution->attribution;
    $equipement = $attribution->equipement;
    $ressource = $attribution->ressource;
    $site = $attribution->site;

    $etatClass = match ($restitution->etat_retour) {
        'bon' => 'success',
        'acceptable' => 'primary',
        'hors_service' => 'danger',
        default => 'warning',
    };
@endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold mb-1">
            <i class="bi bi-box-arrow-left me-2"></i>
            Détail de la restitution
            <code style="font-size:14px">{{ $attribution->numero_fiche }}</code>
        </h5>
        <small class="text-muted">
            Restitution enregistrée le
            {{ $restitution->created_at?->format('d/m/Y à H:i') ?? '—' }}
        </small>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('pdf.restitution', $attribution) }}"
           target="_blank"
           class="btn btn-outline-danger btn-sm">
            <i class="bi bi-file-pdf me-1"></i>Fiche PDF
        </a>

        <a href="{{ route('attributions.show', $attribution) }}"
           class="btn btn-outline-primary btn-sm">
            <i class="bi bi-box-arrow-in-right me-1"></i>Voir l'attribution
        </a>

        <a href="{{ route('restitutions.index') }}"
           class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Retour
        </a>
    </div>
</div>

<div class="row g-3">

    {{-- Colonne gauche --}}
    <div class="col-md-5">

        {{-- Statut de restitution --}}
        <div class="card mb-3">
            <div class="card-body text-center py-4">
                <div class="mb-2">
                    <span class="badge bg-success"
                          style="font-size:14px;padding:8px 20px">
                        <i class="bi bi-check-circle me-2"></i>Restitution enregistrée
                    </span>
                </div>

                <small class="text-muted">
                    Le {{ $restitution->date_restitution->format('d/m/Y') }}
                </small>
            </div>
        </div>

        {{-- Bénéficiaire --}}
        <div class="card mb-3">
            <div class="card-header fw-semibold">
                <i class="bi bi-person me-2"></i>Bénéficiaire
            </div>

            <div class="card-body">
                <dl class="row mb-0" style="font-size:13.5px">

                    <dt class="col-5 text-muted">Nom & Prénom</dt>
                    <dd class="col-7 fw-medium">
                        <a href="{{ route('ressources.show', $ressource) }}"
                           class="text-decoration-none">
                            {{ $ressource->nom_complet }}
                        </a>
                    </dd>

                    <dt class="col-5 text-muted">Matricule</dt>
                    <dd class="col-7">
                        <code>{{ $ressource->matricule }}</code>
                    </dd>

                    <dt class="col-5 text-muted">Poste</dt>
                    <dd class="col-7">{{ $ressource->poste ?? '—' }}</dd>

                    <dt class="col-5 text-muted">Département</dt>
                    <dd class="col-7">{{ $ressource->departement ?? '—' }}</dd>

                    <dt class="col-5 text-muted">Email</dt>
                    <dd class="col-7" style="font-size:12px">
                        {{ $ressource->email ?? '—' }}
                    </dd>

                    <dt class="col-5 text-muted">Téléphone</dt>
                    <dd class="col-7">{{ $ressource->telephone ?? '—' }}</dd>

                </dl>
            </div>
        </div>

        {{-- Site --}}
        <div class="card">
            <div class="card-header fw-semibold">
                <i class="bi bi-building me-2"></i>Site concerné
            </div>

            <div class="card-body">
                <dl class="row mb-0" style="font-size:13.5px">

                    <dt class="col-5 text-muted">Site</dt>
                    <dd class="col-7 fw-medium">
                        <a href="{{ route('sites.show', $site) }}"
                           class="text-decoration-none">
                            {{ $site->nom }}
                        </a>
                    </dd>

                    <dt class="col-5 text-muted">Ville</dt>
                    <dd class="col-7">{{ $site->ville ?? '—' }}</dd>

                    <dt class="col-5 text-muted">Date d'attribution</dt>
                    <dd class="col-7">
                        {{ $attribution->date_attribution->format('d/m/Y') }}
                    </dd>

                    <dt class="col-5 text-muted">Attribué par</dt>
                    <dd class="col-7">{{ $attribution->attribue_par ?? '—' }}</dd>

                </dl>
            </div>
        </div>

    </div>

    {{-- Colonne droite --}}
    <div class="col-md-7">

        {{-- Équipement --}}
        <div class="card mb-3">
            <div class="card-header fw-semibold">
                <i class="bi bi-laptop me-2"></i>Équipement restitué
            </div>

            <div class="card-body">
                <div class="d-flex align-items-start gap-3 flex-wrap">

                    <div class="bg-light rounded p-3">
                        <i class="bi bi-laptop text-primary" style="font-size:32px"></i>
                    </div>

                    <div class="flex-grow-1">
                        <h6 class="fw-bold mb-1">{{ $equipement->designation }}</h6>

                        <div class="row g-2" style="font-size:13px">

                            <div class="col-6">
                                <span class="text-muted">Code inventaire :</span><br>
                                <code>{{ $equipement->code_inventaire }}</code>
                            </div>

                            <div class="col-6">
                                <span class="text-muted">Type :</span><br>
                                <span class="badge bg-light text-dark border">
                                    {{ ucfirst($equipement->type) }}
                                </span>
                            </div>

                            <div class="col-6">
                                <span class="text-muted">Marque / Modèle :</span><br>
                                {{ $equipement->marque ?? '—' }}
                                {{ $equipement->modele ?? '' }}
                            </div>

                            <div class="col-6">
                                <span class="text-muted">N° de série :</span><br>
                                <code style="font-size:11px">
                                    {{ $equipement->numero_serie ?? '—' }}
                                </code>
                            </div>

                            <div class="col-6">
                                <span class="text-muted">Statut actuel :</span><br>
                                @php
                                    $statutColors = [
                                        'disponible' => 'success',
                                        'attribue' => 'primary',
                                        'en_reparation' => 'warning',
                                        'hors_service' => 'danger',
                                    ];
                                @endphp

                                <span class="badge bg-{{ $statutColors[$equipement->statut] ?? 'secondary' }}">
                                    {{ ucfirst(str_replace('_', ' ', $equipement->statut)) }}
                                </span>
                            </div>

                        </div>
                    </div>

                    @if($equipement->qr_code)
                        <div class="text-center">
                            <img src="{{ asset('storage/'.$equipement->qr_code) }}"
                                 alt="QR Code"
                                 style="width:80px;height:80px">
                            <div class="text-muted mt-1" style="font-size:10px">
                                QR Code
                            </div>
                        </div>
                    @endif

                </div>

                <div class="mt-3">
                    <a href="{{ route('equipements.show', $equipement) }}"
                       class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye me-1"></i>Voir l'équipement
                    </a>
                </div>
            </div>
        </div>

        {{-- Détails de restitution --}}
        <div class="card border-success mb-3">
            <div class="card-header bg-success text-white fw-semibold">
                <i class="bi bi-clipboard-check me-2"></i>Détails de la restitution
            </div>

            <div class="card-body">
                <dl class="row mb-0" style="font-size:13.5px">

                    <dt class="col-5 text-muted">Date de restitution</dt>
                    <dd class="col-7 fw-medium">
                        {{ $restitution->date_restitution->format('d/m/Y') }}
                    </dd>

                    <dt class="col-5 text-muted">Reçu par</dt>
                    <dd class="col-7">{{ $restitution->recu_par }}</dd>

                    <dt class="col-5 text-muted">État au retour</dt>
                    <dd class="col-7">
                        <span class="badge bg-{{ $etatClass }}">
                            {{ ucfirst(str_replace('_', ' ', $restitution->etat_retour)) }}
                        </span>
                    </dd>

                    @if($restitution->observation)
                        <dt class="col-5 text-muted">Observations</dt>
                        <dd class="col-7">{{ $restitution->observation }}</dd>
                    @endif

                    <dt class="col-5 text-muted">Durée d'attribution</dt>
                    <dd class="col-7">
                        {{ $attribution->date_attribution->diffInDays($restitution->date_restitution) }}
                        jour(s)
                    </dd>

                </dl>
            </div>
        </div>

        {{-- Observation initiale de l'attribution --}}
        @if($attribution->observation)
            <div class="card mb-3">
                <div class="card-header fw-semibold">
                    <i class="bi bi-sticky me-2"></i>Observation de l'attribution
                </div>

                <div class="card-body" style="font-size:13.5px">
                    {{ $attribution->observation }}
                </div>
            </div>
        @endif

        <div class="d-flex justify-content-end">
            <a href="{{ route('pdf.restitution', $attribution) }}"
               target="_blank"
               class="btn btn-outline-danger btn-sm">
                <i class="bi bi-file-pdf me-1"></i>Fiche restitution PDF
            </a>
        </div>

    </div>
</div>

@endsection
