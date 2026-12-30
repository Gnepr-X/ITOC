@extends('layouts.app')

@section('title', 'Départements')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="mb-1 fw-bold">Départements</h5>
        <small class="text-muted">{{ $departments->total() }} département(s) enregistré(s)</small>
    </div>

    @can('departments.create')
        <a href="{{ route('departments.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Nouveau département
        </a>
    @endcan
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- RECHERCHE ET FILTRES --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('departments.index') }}">
            <div class="row g-3 align-items-end">

                <div class="col-md-6">
                    <label class="form-label">Recherche</label>
                    <input type="text"
                           name="search"
                           class="form-control"
                           value="{{ request('search') }}"
                           placeholder="Nom ou code du département">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Statut</label>
                    <select name="actif" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="1" @selected(request('actif') === '1')>Actifs</option>
                        <option value="0" @selected(request('actif') === '0')>Inactifs</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i> Filtrer
                    </button>

                    <a href="{{ route('departments.index') }}"
                       class="btn btn-outline-secondary">
                        Réinitialiser
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- LISTE DES DEPARTEMENTS --}}
<div class="row g-3">

    @forelse($departments as $department)

        <div class="col-md-6 col-xl-4">
            <div class="card h-100">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-start mb-3">

                        <div>
                            <h6 class="fw-bold mb-1">
                                {{ $department->nom }}
                            </h6>

                            <small class="text-muted">
                                Code : {{ $department->code }}
                            </small>
                        </div>

                        @if($department->actif)
                            <span class="badge bg-success">Actif</span>
                        @else
                            <span class="badge bg-secondary">Inactif</span>
                        @endif

                    </div>

                    <div class="bg-light rounded p-3 mb-3 text-center">
                        <div class="fw-bold text-primary fs-4">
                            {{ $department->employes_actifs_count }}
                        </div>
                        <small class="text-muted">Employé(s) actif(s)</small>
                    </div>

                    @if($department->description)
                        <p class="text-muted small mb-3">
                            {{ $department->description }}
                        </p>
                    @else
                        <p class="text-muted small fst-italic mb-3">
                            Aucune description renseignée.
                        </p>
                    @endif

                    <div class="d-flex gap-2">

                        @can('departments.update')
                            <a href="{{ route('departments.edit', $department) }}"
                               class="btn btn-sm btn-outline-secondary flex-grow-1">
                                <i class="bi bi-pencil me-1"></i> Modifier
                            </a>

                            <form method="POST"
                                  action="{{ route('departments.toggle-active', $department) }}"
                                  onsubmit="return confirm('{{ $department->actif ? 'Désactiver' : 'Réactiver' }} ce département ?')">
                                @csrf
                                @method('PATCH')

                                @if($department->actif)
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Désactiver">
                                        <i class="bi bi-toggle-off"></i>
                                    </button>
                                @else
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-success"
                                            title="Réactiver">
                                        <i class="bi bi-toggle-on"></i>
                                    </button>
                                @endif
                            </form>
                        @endcan

                    </div>

                </div>
            </div>
        </div>

    @empty

        <div class="col-12">
            <div class="empty-state">
                <i class="bi bi-diagram-3"></i>
                <p>Aucun département trouvé.</p>

                @can('departments.create')
                    <a href="{{ route('departments.create') }}"
                       class="btn btn-primary">
                        Ajouter le premier département
                    </a>
                @endcan
            </div>
        </div>

    @endforelse

</div>

<div class="mt-4">
    {{ $departments->links() }}
</div>

@endsection