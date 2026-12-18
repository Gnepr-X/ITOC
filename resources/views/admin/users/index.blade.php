@extends('layouts.app')

@section('title', 'Gestion des utilisateurs')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Gestion des utilisateurs</h3>
            <p class="text-muted mb-0">
                Administration des comptes et contrôle des accès.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>N°</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Employé associé</th>
                            <th>Rôle</th>
                            <th>Statut</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>

                                <td>{{ $user->name }}</td>

                                <td>{{ $user->email }}</td>

                                <td>
                                    {{ $user->employee?->nom_complet ?? 'Non associé' }}
                                </td>

                                <td>
                                    @foreach($user->getRoleNames() as $role)
                                        <span class="badge bg-primary">
                                            {{ $role }}
                                        </span>
                                    @endforeach
                                </td>

                                <td>
                                    @if($user->actif)
                                        <span class="badge bg-success">Actif</span>
                                    @else
                                        <span class="badge bg-danger">Désactivé</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if(!$user->hasRole('Super Admin'))

                                        <form method="POST"
                                              action="{{ route('admin.users.toggle-status', $user) }}"
                                              onsubmit="return confirm('Confirmer le changement de statut de ce compte ?')">

                                            @csrf
                                            @method('PATCH')

                                            @if($user->actif)
                                                <button type="submit" class="btn btn-sm btn-warning">
                                                    Désactiver
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    Activer
                                                </button>
                                            @endif

                                        </form>

                                    @else
                                        <span class="text-muted">Compte protégé</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Aucun utilisateur enregistré.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $users->links() }}
            </div>

        </div>
    </div>

</div>

@endsection