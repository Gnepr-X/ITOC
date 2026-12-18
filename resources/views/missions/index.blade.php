@extends('layouts.app')

@section('title', 'Gestion des missions')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-clipboard2-check text-primary me-2"></i>
            Gestion des missions
        </h4>
        <p class="text-muted mb-0" style="font-size:13px;">
            Suivi des missions et des déplacements des techniciens.
        </p>
    </div>

    @can('missions.create')
        <a href="{{ route('missions.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Nouvelle mission
        </a>
    @endcan
</div>

{{-- Statistiques --}}
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small">Total missions</div>
                    <h4 class="fw-bold mb-0">{{ $missions->total() }}</h4>
                </div>
                <i class="bi bi-clipboard-data fs-2 text-primary"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small">En attente</div>
                    <h4 class="fw-bold mb-0 text-warning">
                        {{ \App\Models\Mission::where('statut', 'en_attente')->count() }}
                    </h4>
                </div>
                <i class="bi bi-hourglass-split fs-2 text-warning"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small">En cours</div>
                    <h4 class="fw-bold mb-0 text-info">
                        {{ \App\Models\Mission::where('statut', 'en_cours')->count() }}
                    </h4>
                </div>
                <i class="bi bi-truck fs-2 text-info"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small">Terminées</div>
                    <h4 class="fw-bold mb-0 text-success">
                        {{ \App\Models\Mission::where('statut', 'terminee')->count() }}
                    </h4>
                </div>
                <i class="bi bi-check-circle fs-2 text-success"></i>
            </div>
        </div>
    </div>

</div>

{{-- Filtres --}}
<div class="filter-bar">
    <form method="GET" action="{{ route('missions.index') }}">
        <div class="row g-2 align-items-end">

            <div class="col-md-3">
                <label class="form-label small fw-semibold">Recherche</label>
                <input type="text"
                       name="search"
                       class="form-control form-control-sm"
                       placeholder="Référence ou objet..."
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-semibold">Site</label>
                <select name="site_id" class="form-select form-select-sm">
                    <option value="">Tous les sites</option>
                    @foreach($sites as $site)
                        <option value="{{ $site->id }}"
                            @selected(request('site_id') == $site->id)>
                            {{ $site->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-semibold">Technicien</label>
                <select name="employee_id" class="form-select form-select-sm">
                    <option value="">Tous</option>
                    @foreach($techniciens as $technicien)
                        <option value="{{ $technicien->id }}"
                            @selected(request('employee_id') == $technicien->id)>
                            {{ $technicien->nom }} {{ $technicien->prenom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-semibold">Statut</label>
                <select name="statut" class="form-select form-select-sm">
                    <option value="">Tous</option>
                    <option value="en_attente" @selected(request('statut') == 'en_attente')>En attente</option>
                    <option value="validee" @selected(request('statut') == 'validee')>Validée</option>
                    <option value="en_cours" @selected(request('statut') == 'en_cours')>En cours</option>
                    <option value="terminee" @selected(request('statut') == 'terminee')>Terminée</option>
                    <option value="annulee" @selected(request('statut') == 'annulee')>Annulée</option>
                </select>
            </div>

            <div class="col-md-1">
                <label class="form-label small fw-semibold">Mois</label>
                <select name="mois" class="form-select form-select-sm">
                    <option value="">Tous</option>
                    @foreach(range(1, 12) as $mois)
                        <option value="{{ $mois }}"
                            @selected(request('mois') == $mois)>
                            {{ str_pad($mois, 2, '0', STR_PAD_LEFT) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-1">
                <label class="form-label small fw-semibold">Année</label>
                <input type="number"
                       name="annee"
                       class="form-control form-control-sm"
                       value="{{ request('annee') }}"
                       placeholder="{{ date('Y') }}">
            </div>

            <div class="col-md-1 d-grid">
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="bi bi-search"></i>
                </button>
            </div>

        </div>

        @if(request()->query())
            <div class="mt-2">
                <a href="{{ route('missions.index') }}"
                   class="text-decoration-none small text-danger">
                    <i class="bi bi-x-circle me-1"></i>Réinitialiser les filtres
                </a>
            </div>
        @endif
    </form>
</div>

{{-- Tableau des missions --}}
<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">
            <i class="bi bi-list-ul me-2"></i>
            Liste des missions
        </h6>

        <span class="badge bg-light text-dark">
            {{ $missions->total() }} mission(s)
        </span>
    </div>

    <div class="card-body p-0">

        @if($missions->count() > 0)

            <div class="table-responsive">
                <table class="table table-hover mb-0">

                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Objet</th>
                            <th>Site</th>
                            <th>Demandeur</th>
                            <th>Techniciens</th>
                            <th>Départ</th>
                            <th>Retour prévu</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($missions as $mission)

                            <tr>
                                <td>
                                    <span class="fw-bold text-primary">
                                        {{ $mission->reference }}
                                    </span>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $mission->objet }}
                                    </div>
                                    <small class="text-muted">
                                        {{ \Illuminate\Support\Str::limit($mission->description, 45) }}
                                    </small>
                                </td>

                                <td>
                                    {{ $mission->site->nom ?? 'Non renseigné' }}
                                </td>

                                <td>
                                    @if($mission->demandeur)
                                        {{ $mission->demandeur->nom }}
                                        {{ $mission->demandeur->prenom }}
                                    @else
                                        <span class="text-muted">Non renseigné</span>
                                    @endif
                                </td>

                                <td>
                                    @foreach($mission->techniciens as $technicien)
                                        <span class="badge bg-light text-dark mb-1">
                                            {{ $technicien->nom }} {{ $technicien->prenom }}
                                        </span>
                                    @endforeach
                                </td>

                                <td>
                                    {{ $mission->date_depart?->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ $mission->date_retour_prevue?->format('d/m/Y') }}
                                </td>

                                <td>
                                    @php
                                        $badges = [
                                            'en_attente' => ['warning', 'En attente'],
                                            'validee'    => ['primary', 'Validée'],
                                            'en_cours'   => ['info', 'En cours'],
                                            'terminee'   => ['success', 'Terminée'],
                                            'annulee'    => ['danger', 'Annulée'],
                                        ];

                                        $badge = $badges[$mission->statut] ?? ['secondary', $mission->statut];
                                    @endphp

                                    <span class="badge bg-{{ $badge[0] }}">
                                        {{ $badge[1] }}
                                    </span>
                                </td>

                                <td class="text-center text-nowrap">

                                    <a href="{{ route('missions.show', $mission->id) }}"
                                       class="btn btn-sm btn-outline-primary btn-action"
                                       title="Consulter">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    @can('missions.update')
                                        @if(!in_array($mission->statut, ['terminee', 'annulee']))
                                            <a href="{{ route('missions.edit', $mission->id) }}"
                                               class="btn btn-sm btn-outline-warning btn-action"
                                               title="Modifier">
                                                <i class="bi bi-pencil"></i>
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

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-success btn-action"
                                                        title="Valider">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endrole

                                </td>
                            </tr>

                        @endforeach
                    </tbody>

                </table>
            </div>

            <div class="p-3">
                {{ $missions->links() }}
            </div>

        @else

            <div class="empty-state">
                <i class="bi bi-clipboard-x"></i>
                <h6 class="fw-bold">Aucune mission trouvée</h6>
                <p class="mb-0">Aucune mission ne correspond aux critères sélectionnés.</p>
            </div>

        @endif

    </div>
</div>

@endsection