@extends('layouts.app')

@section('title', 'Historique des dépenses')

@section('content')

<div class="container-fluid">

    {{-- En-tête --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h4 class="mb-1">Historique des dépenses</h4>
            <p class="text-muted mb-0">
                Consultation et suivi des dépenses liées aux missions.
            </p>
        </div>

        @can('mission-depenses.create')
            <a href="{{ route('mission-depenses.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Nouvelle dépense
            </a>
        @endcan

    </div>

    {{-- Message de succès --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Statistiques --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted small">Nombre de dépenses affichées</div>
                    <h4 class="mb-0">{{ $depenses->total() }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted small">Montant de cette page</div>
                    <h4 class="mb-0">
                        {{ number_format($depenses->getCollection()->sum(fn($d) => (float) $d->montant), 0, ',', ' ') }}
                        FCFA
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted small">Nombre de pages</div>
                    <h4 class="mb-0">{{ $depenses->lastPage() }}</h4>
                </div>
            </div>
        </div>

    </div>

    {{-- Filtres --}}
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-white">
            <h6 class="mb-0">
                <i class="bi bi-funnel me-1"></i>
                Filtres de recherche
            </h6>
        </div>

        <div class="card-body">

            <form method="GET" action="{{ route('mission-depenses.index') }}">

                <div class="row g-3">

                    {{-- Mission --}}
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label">Mission</label>

                        <select name="mission_id" class="form-select">
                            <option value="">Toutes les missions</option>

                            @foreach ($missions as $mission)
                                <option value="{{ $mission->id }}"
                                    @selected(request('mission_id') == $mission->id)>
                                    {{ $mission->reference }} — {{ $mission->objet }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Site --}}
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label">Site</label>

                        <select name="site_id" class="form-select">
                            <option value="">Tous les sites</option>

                            @foreach ($sites as $site)
                                <option value="{{ $site->id }}"
                                    @selected(request('site_id') == $site->id)>
                                    {{ $site->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Technicien --}}
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label">Technicien</label>

                        <select name="employee_id" class="form-select">
                            <option value="">Tous les techniciens</option>

                            @foreach ($techniciens as $technicien)
                                <option value="{{ $technicien->id }}"
                                    @selected(request('employee_id') == $technicien->id)>
                                    {{ $technicien->nom_complet }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Catégorie --}}
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label">Catégorie</label>

                        <select name="categorie" class="form-select">
                            <option value="">Toutes les catégories</option>
                            <option value="transport" @selected(request('categorie') == 'transport')>
                                Transport
                            </option>
                            <option value="hebergement" @selected(request('categorie') == 'hebergement')>
                                Hébergement
                            </option>
                            <option value="restauration" @selected(request('categorie') == 'restauration')>
                                Restauration
                            </option>
                            <option value="achat_materiel" @selected(request('categorie') == 'achat_materiel')>
                                Achat de matériel
                            </option>
                            <option value="autres_frais" @selected(request('categorie') == 'autres_frais')>
                                Autres frais
                            </option>
                        </select>
                    </div>

                    {{-- Mois --}}
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label">Mois</label>

                        <select name="mois" class="form-select">
                            <option value="">Tous les mois</option>

                            @foreach ([
                                1 => 'Janvier',
                                2 => 'Février',
                                3 => 'Mars',
                                4 => 'Avril',
                                5 => 'Mai',
                                6 => 'Juin',
                                7 => 'Juillet',
                                8 => 'Août',
                                9 => 'Septembre',
                                10 => 'Octobre',
                                11 => 'Novembre',
                                12 => 'Décembre'
                            ] as $numero => $nom)
                                <option value="{{ $numero }}"
                                    @selected(request('mois') == $numero)>
                                    {{ $nom }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- Année --}}
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label">Année</label>

                        <select name="annee" class="form-select">
                            <option value="">Toutes les années</option>

                            @for ($annee = now()->year; $annee >= now()->year - 10; $annee--)
                                <option value="{{ $annee }}"
                                    @selected(request('annee') == $annee)>
                                    {{ $annee }}
                                </option>
                            @endfor

                        </select>
                    </div>

                    {{-- Boutons --}}
                    <div class="col-lg-3 col-md-6 d-flex align-items-end gap-2">

                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search me-1"></i>
                            Filtrer
                        </button>

                        <a href="{{ route('mission-depenses.index') }}"
                           class="btn btn-outline-secondary"
                           title="Réinitialiser les filtres">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>

                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- Tableau --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Liste des dépenses</h6>
            <span class="badge bg-primary">
                {{ $depenses->total() }} résultat(s)
            </span>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>Référence</th>
                            <th>Date</th>
                            <th>Mission</th>
                            <th>Site</th>
                            <th>Catégorie</th>
                            <th>Technicien</th>
                            <th class="text-end">Montant</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($depenses as $depense)

                            <tr>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $depense->reference }}
                                    </span>
                                </td>

                                <td>
                                    {{ $depense->date_depense?->format('d/m/Y') }}
                                </td>

                                <td>
                                    @if ($depense->mission)
                                        <div class="fw-semibold">
                                            {{ $depense->mission->reference }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $depense->mission->objet }}
                                        </small>
                                    @else
                                        <span class="text-muted">Mission indisponible</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $depense->mission->site->nom ?? '—' }}
                                </td>

                                <td>
                                    @php
                                        $categories = [
                                            'transport' => 'Transport',
                                            'hebergement' => 'Hébergement',
                                            'restauration' => 'Restauration',
                                            'achat_materiel' => 'Achat de matériel',
                                            'autres_frais' => 'Autres frais',
                                        ];
                                    @endphp

                                    <span class="badge bg-light text-dark border">
                                        {{ $categories[$depense->categorie] ?? $depense->categorie }}
                                    </span>
                                </td>

                                <td>
                                    {{ $depense->technicien->nom_complet ?? 'Non précisé' }}
                                </td>

                                <td class="text-end fw-semibold text-nowrap">
                                    {{ number_format((float) $depense->montant, 0, ',', ' ') }}
                                    FCFA
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('mission-depenses.show', $depense) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Consulter">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-5">

                                    <i class="bi bi-receipt text-muted fs-2"></i>

                                    <p class="text-muted mt-2 mb-0">
                                        Aucune dépense trouvée.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        @if ($depenses->hasPages())
            <div class="card-footer bg-white">
                {{ $depenses->links() }}
            </div>
        @endif

    </div>

</div>

@endsection