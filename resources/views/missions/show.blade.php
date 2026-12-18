@extends('layouts.app')

@section('title', 'Détail de la mission')

@section('content')

@php
    $badges = [
        'en_attente' => ['warning', 'En attente'],
        'validee'    => ['primary', 'Validée'],
        'en_cours'   => ['info', 'En cours'],
        'terminee'   => ['success', 'Terminée'],
        'annulee'    => ['danger', 'Annulée'],
    ];

    $badge = $badges[$mission->statut] ?? ['secondary', $mission->statut];

    $duree = ($mission->date_depart && $mission->date_retour_prevue)
        ? $mission->date_depart->diffInDays($mission->date_retour_prevue) + 1
        : null;
@endphp

<!-- <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-clipboard2-check text-primary me-2"></i>
            Mission {{ $mission->reference }}
        </h4>
        <p class="text-muted mb-0" style="font-size:13px;">
            Détail de la mission et des techniciens affectés.
        </p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('missions.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Retour à la liste
        </a>

        @can('missions.update')
            @if(!in_array($mission->statut, ['terminee', 'annulee']))
                <a href="{{ route('missions.edit', $mission->id) }}" class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i>
                    Modifier
                </a>
            @endif
        @endcan

        @role('Super Admin')
            @if($mission->statut === 'en_attente')
                <form method="POST"
                      action="{{ route('missions.valider', $mission->id) }}"
                      class="d-inline"
                      onsubmit="return confirm('Confirmer la validation de cette mission ?')">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg me-1"></i>
                        Valider
                    </button>
                </form>
            @endif
        @endrole
    </div>
</div> -->

{{-- En-tête et actions de la mission --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-clipboard2-check text-primary me-2"></i>
            Mission {{ $mission->reference }}
        </h4>
        <p class="text-muted mb-0" style="font-size:13px;">
            Détail de la mission et des techniciens affectés.
        </p>
    </div>

    <div class="d-flex gap-2 flex-wrap">

        <a href="{{ route('missions.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>

        {{-- Modification --}}
        @can('missions.update')
            @if(!in_array($mission->statut, ['terminee', 'annulee']))
                <a href="{{ route('missions.edit', $mission->id) }}"
                   class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i> Modifier
                </a>
            @endif
        @endcan

        {{-- Validation --}}
        @role('Super Admin')
            @if($mission->statut === 'en_attente')
                <form method="POST"
                      action="{{ route('missions.valider', $mission->id) }}"
                      onsubmit="return confirm('Confirmer la validation de cette mission ?')">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg me-1"></i> Valider
                    </button>
                </form>
            @endif
        @endrole

        {{-- Démarrage --}}
        @can('missions.update')
            @if($mission->statut === 'validee')
                <form method="POST"
                      action="{{ route('missions.demarrer', $mission->id) }}"
                      onsubmit="return confirm('Confirmer le démarrage de cette mission ?')">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-play-fill me-1"></i> Démarrer
                    </button>
                </form>
            @endif
        @endcan

        {{-- Terminer --}}
        @can('missions.update')
            @if($mission->statut === 'en_cours')
                <button type="button"
                        class="btn btn-success"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTerminer">
                    <i class="bi bi-check-circle me-1"></i> Terminer
                </button>
            @endif
        @endcan

        {{-- Annuler --}}
        @role('Super Admin')
            @if(!in_array($mission->statut, ['terminee', 'annulee']))
                <button type="button"
                        class="btn btn-outline-danger"
                        data-bs-toggle="modal"
                        data-bs-target="#modalAnnuler">
                    <i class="bi bi-x-circle me-1"></i> Annuler
                </button>
            @endif
        @endrole

    </div>
</div>

{{-- Modal de clôture --}}
@if($mission->statut === 'en_cours')
    <div class="modal fade" id="modalTerminer" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <form method="POST"
                      action="{{ route('missions.terminer', $mission->id) }}">
                    @csrf
                    @method('PATCH')

                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            Clôturer la mission
                        </h5>
                        <button type="button" class="btn-close"
                                data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label">
                                Date de retour effective *
                            </label>
                            <input type="date"
                                   name="date_retour_effective"
                                   class="form-control"
                                   value="{{ old('date_retour_effective', now()->format('Y-m-d')) }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Compte rendu de mission *
                            </label>
                            <textarea name="rapport"
                                      class="form-control"
                                      rows="5"
                                      required>{{ old('rapport') }}</textarea>
                        </div>

                        <div class="alert alert-info mb-0">
                            La clôture est définitive. Vérifie les informations
                            avant de confirmer.
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">
                            Retour
                        </button>

                        <button type="submit" class="btn btn-success">
                            Confirmer la clôture
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endif

{{-- Modal d'annulation --}}
@role('Super Admin')
    @if(!in_array($mission->statut, ['terminee', 'annulee']))
        <div class="modal fade" id="modalAnnuler" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">

                    <form method="POST"
                          action="{{ route('missions.annuler', $mission->id) }}">
                        @csrf
                        @method('PATCH')

                        <div class="modal-header">
                            <h5 class="modal-title text-danger">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                Annuler la mission
                            </h5>
                            <button type="button" class="btn-close"
                                    data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <div class="alert alert-warning">
                                Cette opération changera définitivement
                                le statut de la mission en « Annulée ».
                            </div>

                            <label class="form-label">
                                Motif de l'annulation *
                            </label>

                            <textarea name="commentaire"
                                      class="form-control"
                                      rows="4"
                                      minlength="5"
                                      maxlength="1000"
                                      required></textarea>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">
                                Retour
                            </button>

                            <button type="submit" class="btn btn-danger">
                                Confirmer l'annulation
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    @endif
@endrole

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="row g-4">

    {{-- Colonne principale --}}
    <div class="col-lg-8">

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Informations générales
                </h6>

                <span class="badge bg-{{ $badge[0] }}">
                    {{ $badge[1] }}
                </span>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <div class="text-muted small">Référence</div>
                        <div class="fw-bold text-primary">{{ $mission->reference }}</div>
                    </div>

                    <div class="col-md-8">
                        <div class="text-muted small">Objet</div>
                        <div class="fw-semibold">{{ $mission->objet }}</div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Site concerné</div>
                        <div class="fw-semibold">
                            {{ $mission->site->nom ?? 'Non renseigné' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Demandeur</div>
                        <div class="fw-semibold">
                            @if($mission->demandeur)
                                {{ $mission->demandeur->nom }} {{ $mission->demandeur->prenom }}
                                @if($mission->demandeur->matricule)
                                    <span class="text-muted">— {{ $mission->demandeur->matricule }}</span>
                                @endif
                            @else
                                <span class="text-muted">Non renseigné</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Moyen de transport</div>
                        <div class="fw-semibold">
                            {{ $mission->moyen_transport ?: 'Non renseigné' }}
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="text-muted small">Description / Travaux à effectuer</div>
                        <div>
                            @if($mission->description)
                                {!! nl2br(e($mission->description)) !!}
                            @else
                                <span class="text-muted">Aucune description.</span>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-people me-2"></i>
                    Techniciens affectés
                    <span class="badge bg-light text-dark ms-1">
                        {{ $mission->techniciens->count() }}
                    </span>
                </h6>
            </div>

            <div class="card-body p-0">
                @if($mission->techniciens->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nom et prénom</th>
                                    <th>Matricule</th>
                                    <th>Site</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mission->techniciens as $technicien)
                                    <tr>
                                        <td class="fw-semibold">
                                            {{ $technicien->nom }} {{ $technicien->prenom }}
                                        </td>
                                        <td>{{ $technicien->matricule ?? '—' }}</td>
                                        <td>{{ $technicien->site->nom ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-people"></i>
                        <h6 class="fw-bold">Aucun technicien affecté</h6>
                        <p class="mb-0">Cette mission n'a pas encore de technicien.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Rapport de mission --}}
        @if($mission->statut === 'terminee' && $mission->rapport)
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-file-earmark-text me-2"></i>
                        Rapport de mission
                    </h6>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <div class="text-muted small">Date de retour effective</div>
                        <div class="fw-semibold">
                            {{ $mission->date_retour_effective?->format('d/m/Y') ?? 'Non renseignée' }}
                        </div>
                    </div>

                    <hr>

                    <div class="text-muted small mb-2">Compte rendu des travaux</div>

                    <div style="white-space: pre-wrap; overflow-wrap: anywhere; max-width: 100%;">{{ $mission->rapport }}</div>
                </div>
            </div>
        @endif

    </div>

    {{-- Colonne latérale --}}
    <div class="col-lg-4">

        <div class="card mb-4">
            <div class="card-header">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-calendar-event me-2"></i>
                    Période de la mission
                </h6>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <div class="text-muted small">Date de départ</div>
                    <div class="fw-semibold">
                        {{ $mission->date_depart?->format('d/m/Y') ?? 'Non renseignée' }}
                    </div>
                </div>

                <div class="mb-3">
                    <div class="text-muted small">Date de retour prévue</div>
                    <div class="fw-semibold">
                        {{ $mission->date_retour_prevue?->format('d/m/Y') ?? 'Non renseignée' }}
                    </div>
                </div>

                @if($duree)
                    <div>
                        <div class="text-muted small">Durée prévue</div>
                        <div class="fw-semibold">
                            {{ $duree }} jour{{ $duree > 1 ? 's' : '' }}
                        </div>
                    </div>
                @endif

            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-flag me-2"></i>
                    Statut
                </h6>
            </div>

            <div class="card-body">
                <span class="badge bg-{{ $badge[0] }} fs-6">
                    {{ $badge[1] }}
                </span>
            </div>
        </div>

        {{-- Historique de la mission --}}
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-clock-history me-2"></i>
                    Historique de la mission
                </h6>
            </div>

            <div class="card-body">
                @forelse($mission->historiques->sortBy('created_at') as $historique)
                    <div class="d-flex gap-3 pb-3 mb-3 border-bottom">

                        <div class="text-primary fs-5">
                            <i class="bi bi-record-circle"></i>
                        </div>

                        <div class="flex-grow-1" style="min-width: 0; overflow-wrap: anywhere;">
                            <div class="d-flex flex-wrap justify-content-between gap-2">
                                <strong>
                                    {{ ucfirst(str_replace('_', ' ', $historique->nouveau_statut)) }}
                                </strong>

                                <small class="text-muted">
                                    {{ $historique->created_at?->format('d/m/Y à H:i') }}
                                </small>
                            </div>

                            @if($historique->ancien_statut)
                                <div class="small text-muted mt-1">
                                    Statut précédent :
                                    {{ ucfirst(str_replace('_', ' ', $historique->ancien_statut)) }}
                                </div>
                            @endif

                            @if($historique->commentaire)
                                <div class="mt-2" style="overflow-wrap: anywhere;">
                                    {{ $historique->commentaire }}
                                </div>
                            @endif

                            <small class="text-muted d-block mt-2">
                                <i class="bi bi-person me-1"></i>
                                {{ $historique->utilisateur->name ?? 'Utilisateur inconnu' }}
                            </small>
                        </div>

                    </div>
                @empty
                    <p class="text-muted mb-0">
                        Aucun historique disponible pour cette mission.
                    </p>
                @endforelse
            </div>
        </div>

    </div>

</div>


@endsection