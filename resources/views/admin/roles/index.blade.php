@extends('layouts.app')
@section('title', 'Rôles et permissions')
@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3>Rôles et permissions</h3>
        <p class="text-muted mb-0">
            Gestion des autorisations attribuées aux différents rôles.
        </p>
    </div>

    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        Seul le Super Admin peut modifier les permissions.
        Le rôle Super Admin est protégé et reste en lecture seule.
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Une erreur est survenue :</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Résumé des rôles --}}
    <div class="row g-3 mb-4">
        @foreach($roles as $role)
            <div class="col-md-6 col-xl">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="text-muted">{{ $role->name }}</h6>
                        <h3 class="mb-0">{{ $role->permissions->count() }}</h3>
                        <small class="text-muted">Permissions attribuées</small>

                        @if($role->name === 'Super Admin')
                            <div class="mt-2">
                                <span class="badge bg-primary">Rôle protégé</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Gestion des permissions --}}
    @foreach($roles as $role)

        <div class="card shadow-sm mb-4">

            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-shield-lock me-2"></i>
                    {{ $role->name }}
                </h5>

                @if($role->name === 'Super Admin')
                    <span class="badge bg-secondary">Lecture seule</span>
                @else
                    <span class="badge bg-success">Modifiable</span>
                @endif
            </div>

            <div class="card-body">

                @if($role->name === 'Super Admin')

                    <div class="alert alert-warning mb-0">
                        Les permissions du Super Admin ne peuvent pas être
                        modifiées depuis cette interface.
                    </div>

                @else

                    <form method="POST"
                          action="{{ route('admin.roles.update', $role->id) }}">

                        @csrf
                        @method('PATCH')

                        <p class="text-muted mb-3">
                            Coche les autorisations que tu souhaites attribuer
                            à ce rôle.
                        </p>

                        @foreach($modules as $moduleKey => $moduleName)

                            @php
                                $modulePermissions = \Spatie\Permission\Models\Permission::where(
                                    'guard_name',
                                    'web'
                                )
                                ->where('name', 'like', $moduleKey . '.%')
                                ->where('name', '!=', 'acces-wifis.password.view')
                                ->orderBy('name')
                                ->get();
                            @endphp

                            @if($modulePermissions->isNotEmpty())

                                <div class="mb-4">

                                    <h6 class="fw-bold border-bottom pb-2">
                                        {{ $moduleName }}
                                    </h6>

                                    <div class="row g-2">

                                        @foreach($modulePermissions as $permission)

                                            @php
                                                $action = substr(
                                                    $permission->name,
                                                    strlen($moduleKey) + 1
                                                );

                                                $actionLabel = $actions[$action] ?? $action;
                                            @endphp

                                            <div class="col-md-6 col-lg-4">
                                                <div class="form-check">
                                                    <input
                                                        class="form-check-input"
                                                        type="checkbox"
                                                        name="permission_ids[]"
                                                        value="{{ $permission->id }}"
                                                        id="role{{ $role->id }}permission{{ $permission->id }}"
                                                        {{ $role->permissions->contains('id', $permission->id) ? 'checked' : '' }}
                                                    >

                                                    <label
                                                        class="form-check-label"
                                                        for="role{{ $role->id }}permission{{ $permission->id }}"
                                                    >
                                                        {{ $actionLabel }}
                                                        <small class="text-muted d-block">
                                                            {{ $permission->name }}
                                                        </small>
                                                    </label>
                                                </div>
                                            </div>

                                        @endforeach

                                    </div>

                                </div>

                            @endif

                        @endforeach

                        {{-- Permission sensible Wi-Fi --}}
                        <div class="alert alert-warning">
                            <strong>
                                <i class="bi bi-lock-fill me-2"></i>
                                Accès aux mots de passe Wi-Fi
                            </strong>
                            <p class="mb-0 mt-1">
                                Cette permission est réservée au Super Admin
                                et ne peut pas être attribuée à ce rôle.
                            </p>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary"
                                    onclick="return confirm('Confirmer la modification des permissions de ce rôle ?')">
                                <i class="bi bi-save me-2"></i>
                                Enregistrer les permissions
                            </button>
                        </div>

                    </form>

                @endif

            </div>
        </div>

    @endforeach

</div>

@endsection