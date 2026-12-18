@extends('layouts.app')
@section('title', 'Mon profil')
@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Mon profil</h3>
            <p class="text-muted mb-0">
                Gestion des informations et de la sécurité de votre compte.
            </p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-person-circle me-2"></i>
                        Informations du compte
                    </h5>
                </div>

                <div class="card-body p-4">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-shield-lock me-2"></i>
                        Sécurité du compte
                    </h5>
                </div>

                <div class="card-body p-4">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

        </div>
    </div>

</div>
@endsection