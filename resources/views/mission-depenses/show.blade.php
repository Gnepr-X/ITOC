@extends('layouts.app')

@section('title', 'Détail de la dépense')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h4 class="mb-1">Détail de la dépense</h4>
            <p class="text-muted mb-0">
                Référence : {{ $depense->reference }}
            </p>
        </div>

        <a href="{{ route('mission-depenses.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Retour à l'historique
        </a>

    </div>

    <div class="row g-4">

        {{-- Informations financières --}}
        <div class="col-lg-8">

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-white">
                    <h6 class="mb-0">Informations de la dépense</h6>
                </div>

                <div class="card-body">

                    <div class="row g-4">

                        <div class="col-md-6">
                            <div class="text-muted small">Référence</div>
                            <div class="fw-semibold">
                                {{ $depense->reference }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="text-muted small">Date de dépense</div>
                            <div class="fw-semibold">
                                {{ $depense->date_depense?->format('d/m/Y') }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="text-muted small">Catégorie</div>
                            <div class="fw-semibold">
                                @php
                                    $categories = [
                                        'transport' => 'Transport',
                                        'hebergement' => 'Hébergement',
                                        'restauration' => 'Restauration',
                                        'achat_materiel' => 'Achat de matériel',
                                        'autres_frais' => 'Autres frais',
                                    ];
                                @endphp

                                {{ $categories[$depense->categorie] ?? $depense->categorie }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="text-muted small">Montant</div>
                            <div class="fs-4 fw-bold text-primary">
                                {{ number_format((float) $depense->montant, 0, ',', ' ') }}
                                FCFA
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="text-muted small">Désignation</div>
                            <div class="fw-semibold">
                                {{ $depense->designation }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="text-muted small">Fournisseur</div>
                            <div>
                                {{ $depense->fournisseur ?: 'Non renseigné' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="text-muted small">Numéro du justificatif</div>
                            <div>
                                {{ $depense->numero_justificatif ?: 'Non renseigné' }}
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="text-muted small">Notes complémentaires</div>
                            <div>
                                {{ $depense->notes ?: 'Aucune note' }}
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- Mission --}}
            <div class="card shadow-sm mb-4">

                <div class="card-header bg-white">
                    <h6 class="mb-0">Mission associée</h6>
                </div>

                <div class="card-body">

                    @if ($depense->mission)

                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="text-muted small">Référence mission</div>
                                <div class="fw-semibold">
                                    {{ $depense->mission->reference }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="text-muted small">Objet</div>
                                <div class="fw-semibold">
                                    {{ $depense->mission->objet }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="text-muted small">Site</div>
                                <div>
                                    {{ $depense->mission->site->nom ?? 'Non renseigné' }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="text-muted small">Demandeur</div>
                                <div>
                                    {{ $depense->mission->demandeur->nom_complet ?? 'Non renseigné' }}
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="text-muted small mb-2">
                                    Techniciens affectés à la mission
                                </div>

                                @forelse ($depense->mission->techniciens as $technicien)
                                    <span class="badge bg-light text-dark border me-1 mb-1">
                                        {{ $technicien->nom_complet }}
                                    </span>
                                @empty
                                    <span class="text-muted">Aucun technicien affecté.</span>
                                @endforelse

                            </div>

                        </div>

                    @else

                        <div class="text-muted">
                            Les informations de la mission ne sont pas disponibles.
                        </div>

                    @endif

                </div>
            </div>

            {{-- Justificatif --}}
            <div class="card shadow-sm">

                <div class="card-header bg-white">
                    <h6 class="mb-0">Justificatif de dépense</h6>
                </div>

                <div class="card-body">

                    @if ($depense->justificatif)

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                            <div>
                                <i class="bi bi-file-earmark-check text-success fs-4 me-2"></i>
                                Justificatif enregistré
                            </div>

                            <a href="{{ route('mission-depenses.justificatif', $depense) }}"
                               class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-download me-1"></i>
                                Consulter / Télécharger
                            </a>

                        </div>

                    @else

                        <div class="text-muted">
                            Aucun justificatif joint à cette dépense.
                        </div>

                    @endif

                </div>
            </div>

        </div>

        {{-- Informations complémentaires --}}
        <div class="col-lg-4">

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-white">
                    <h6 class="mb-0">Technicien concerné</h6>
                </div>

                <div class="card-body">

                    @if ($depense->technicien)
                        <div class="fw-semibold">
                            {{ $depense->technicien->nom_complet }}
                        </div>
                    @else
                        <span class="text-muted">
                            Aucun technicien spécifié.
                        </span>
                    @endif

                </div>
            </div>

            <div class="card shadow-sm">

                <div class="card-header bg-white">
                    <h6 class="mb-0">Enregistrement</h6>
                </div>

                <div class="card-body">

                    <div class="text-muted small">Enregistré par</div>

                    <div class="fw-semibold mb-3">
                        {{ $depense->createur->name ?? 'Utilisateur inconnu' }}
                    </div>

                    <div class="text-muted small">Date de création</div>

                    <div>
                        {{ $depense->created_at?->format('d/m/Y à H:i') }}
                    </div>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection