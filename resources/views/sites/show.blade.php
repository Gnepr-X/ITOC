@extends('layouts.app')

@section('title', 'Supervision - '.$site->nom)

@section('content')

{{-- EN-TÊTE DU SITE --}}
<div class="card mb-4">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary bg-opacity-10 p-3">
                    <i class="bi bi-building text-primary fs-2"></i>
                </div>

                <div>
                    <h4 class="fw-bold mb-1">{{ $site->nom }}</h4>

                    <div class="text-muted small">
                        <i class="bi bi-geo-alt me-1"></i>
                        {{ $site->ville }}

                        @if($site->adresse)
                            · {{ $site->adresse }}
                        @endif
                    </div>

                    <span class="badge bg-success mt-2">
                        <i class="bi bi-check-circle me-1"></i>
                        Site enregistré
                    </span>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">

                <a href="{{ route('pdf.acces_wifi', $site) }}"
                   target="_blank"
                   class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-file-pdf me-1"></i> WIFI PDF
                </a>

                <a href="{{ route('pdf.inventaire') }}?site_id={{ $site->id }}"
                   target="_blank"
                   class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-file-pdf me-1"></i> Inventaire PDF
                </a>

                <a href="{{ route('sites.edit', $site) }}"
                   class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-pencil me-1"></i> Modifier
                </a>

                <a href="{{ route('sites.index') }}"
                   class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Retour
                </a>

            </div>
        </div>

        <hr>

        <div class="row g-3 small">

            <div class="col-md-4">
                <span class="text-muted">Responsable</span>
                <div class="fw-semibold">
                    {{ $site->responsable ?? 'Non renseigné' }}
                </div>
            </div>

            <div class="col-md-4">
                <span class="text-muted">Téléphone</span>
                <div class="fw-semibold">
                    {{ $site->telephone ?? 'Non renseigné' }}
                </div>
            </div>

            <div class="col-md-4">
                <span class="text-muted">Localisation</span>
                <div class="fw-semibold">
                    {{ $site->ville }}
                </div>
            </div>

        </div>
    </div>
</div>


{{-- STATISTIQUES GENERALES --}}
<h6 class="fw-bold mb-3">
    <i class="bi bi-speedometer2 me-2"></i>
    INDICATEURS DE SUPERVISION
</h6>

<div class="row g-3 mb-4">

    @php
        $indicateurs = [
            ['Équipements', $stats['equipements_total'], 'bi-laptop', 'primary'],
            ['Disponibles', $stats['equipements_disponibles'], 'bi-check-circle', 'success'],
            ['En panne', $stats['equipements_en_panne'], 'bi-exclamation-triangle', 'danger'],
            ['Caméras', $stats['cameras'], 'bi-camera-video', 'info'],
            ['Caméras actives', $stats['cameras_actives'], 'bi-camera-video-fill', 'success'],
            ['Alarmes', $stats['alarmes'], 'bi-shield-check', 'warning'],
            ['Employés', $stats['employees'], 'bi-people', 'primary'],
            ['Tickets ouverts', $stats['interventions_ouvertes'], 'bi-tools', 'danger'],
        ];
    @endphp

    @foreach($indicateurs as $indicateur)
        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <div class="text-muted small mb-1">
                            {{ $indicateur[0] }}
                        </div>

                        <div class="fs-3 fw-bold text-{{ $indicateur[3] }}">
                            {{ $indicateur[1] }}
                        </div>
                    </div>

                    <div class="rounded-3 bg-{{ $indicateur[3] }} bg-opacity-10 p-3">
                        <i class="bi {{ $indicateur[2] }} fs-4 text-{{ $indicateur[3] }}"></i>
                    </div>

                </div>
            </div>
        </div>
    @endforeach

</div>


{{-- EQUIPEMENTS --}}
<div class="card mb-4">

    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold">
            <i class="bi bi-laptop me-2 text-primary"></i>
            Parc informatique
        </span>

        <a href="{{ route('equipements.index') }}?site_id={{ $site->id }}"
           class="btn btn-sm btn-outline-primary">
            Voir tout
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">

            <thead>
                <tr>
                    <th>Code inventaire</th>
                    <th>Équipement</th>
                    <th>Type</th>
                    <th>Statut</th>
                </tr>
            </thead>

            <tbody>
                @forelse($site->equipements->take(10) as $eq)

                    @php
                        $couleurs = [
                            'disponible' => 'success',
                            'attribue' => 'primary',
                            'en_reparation' => 'warning',
                            'hors_service' => 'danger',
                        ];
                    @endphp

                    <tr>
                        <td>
                            <code>{{ $eq->code_inventaire }}</code>
                        </td>

                        <td>
                            {{ $eq->marque }} {{ $eq->modele }}
                        </td>

                        <td>{{ $eq->type }}</td>

                        <td>
                            <span class="badge bg-{{ $couleurs[$eq->statut] ?? 'secondary' }}">
                                {{ ucfirst($eq->statut) }}
                            </span>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            Aucun équipement enregistré.
                        </td>
                    </tr>

                @endforelse
            </tbody>

        </table>
    </div>
</div>


{{-- RESEAU ET WIFI --}}
<div class="card mb-4">

    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold">
            <i class="bi bi-wifi me-2 text-primary"></i>
            Réseau et connectivité Internet
        </span>

        <a href="{{ route('acces-wifis.index') }}?site_id={{ $site->id }}"
           class="btn btn-sm btn-outline-primary">
            Gérer les accès
        </a>
    </div>

    <div class="card-body">

        <div class="row g-3">

            @forelse($site->accesWifis as $wifi)

                <div class="col-md-6 col-lg-4">

                    <div class="border rounded-3 p-3 h-100">

                        <div class="d-flex justify-content-between mb-3">

                            <div class="fw-semibold">
                                <i class="bi bi-router me-2"></i>
                                {{ $wifi->nom_box }}
                            </div>

                            <span class="badge {{ $wifi->operateur_badge }}">
                                {{ $wifi->operateur }}
                            </span>

                        </div>

                        <div class="small mb-2">
                            <span class="text-muted">SSID :</span>
                            {{ $wifi->ssid }}
                        </div>

                        <div class="small mb-2">
                            <span class="text-muted">Adresse IP :</span>
                            {{ $wifi->adresse_ip ?? 'Non renseignée' }}
                        </div>

                        <div class="small mb-2">
                            <span class="text-muted">Adresse MAC :</span>
                            {{ $wifi->adresse_mac ?? 'Non renseignée' }}
                        </div>

                        <div class="small">
                            <span class="text-muted">Statut :</span>

                            <span class="badge bg-secondary">
                                {{ ucfirst($wifi->statut ?? 'Non renseigné') }}
                            </span>
                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center text-muted py-4">
                    <i class="bi bi-wifi-off fs-2 d-block mb-2"></i>
                    Aucune connexion Wi-Fi enregistrée.
                </div>

            @endforelse

        </div>

        <div class="alert alert-info small mt-3 mb-0">
            <i class="bi bi-shield-lock me-2"></i>
            Les mots de passe Wi-Fi ne sont pas affichés sur cette fiche.
        </div>

    </div>
</div>


{{-- VIDEOSURVEILLANCE --}}
<div class="card mb-4">

    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold">
            <i class="bi bi-camera-video me-2 text-primary"></i>
            Vidéosurveillance
        </span>

        <a href="{{ route('cameras.index') }}?site_id={{ $site->id }}"
           class="btn btn-sm btn-outline-primary">
            Gérer les caméras
        </a>
    </div>

    <div class="table-responsive">

        <table class="table table-hover mb-0">

            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Marque / Modèle</th>
                    <th>Emplacement</th>
                    <th>Adresse IP</th>
                    <th>Statut</th>
                </tr>
            </thead>

            <tbody>

                @forelse($site->cameras as $camera)

                    <tr>
                        <td>{{ $camera->reference }}</td>

                        <td>
                            {{ $camera->marque }} {{ $camera->modele }}
                        </td>

                        <td>{{ $camera->emplacement }}</td>

                        <td>
                            <code>{{ $camera->adresse_ip ?? '—' }}</code>
                        </td>

                        <td>
                            <span class="badge bg-{{ $camera->statut_badge }}">
                                {{ ucfirst($camera->statut) }}
                            </span>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Aucune caméra installée sur ce site.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</div>


{{-- ALARMES --}}
<div class="card mb-4">

    <div class="card-header">
        <span class="fw-bold">
            <i class="bi bi-shield-lock me-2 text-warning"></i>
            Systèmes d'alarme
        </span>
    </div>

    <div class="card-body">

        <div class="row g-3">

            @forelse($site->alarmes as $alarme)

                <div class="col-md-6 col-lg-4">

                    <div class="border rounded-3 p-3">

                        <div class="d-flex justify-content-between mb-2">

                            <strong>
                                {{ $alarme->type_systeme }}
                            </strong>

                            <span class="badge bg-{{ $alarme->statut_badge }}">
                                {{ ucfirst($alarme->statut) }}
                            </span>

                        </div>

                        <div class="small text-muted">
                            Marque : {{ $alarme->marque ?? '—' }}
                        </div>

                        <div class="small text-muted">
                            Zone couverte : {{ $alarme->zone_couverte ?? '—' }}
                        </div>

                        <div class="small text-muted">
                            Installation :
                            {{ $alarme->date_installation?->format('d/m/Y') ?? '—' }}
                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center text-muted py-3">
                    Aucun système d'alarme enregistré.
                </div>

            @endforelse

        </div>

    </div>
</div>


{{-- PERSONNEL ET RESSOURCES --}}
<div class="row g-3 mb-4">

    <div class="col-lg-6">

        <div class="card h-100">

            <div class="card-header d-flex justify-content-between align-items-center">

                <span class="fw-bold">
                    <i class="bi bi-people me-2 text-primary"></i>
                    Personnel du site
                </span>

            </div>

            <div class="table-responsive">

                <table class="table table-hover mb-0">

                    <thead>
                        <tr>
                            <th>Matricule</th>
                            <th>Nom</th>
                            <th>Poste</th>
                            <th>Statut</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($site->employees->take(8) as $employee)

                            <tr>
                                <td>{{ $employee->matricule }}</td>

                                <td>{{ $employee->nom_complet }}</td>

                                <td>{{ $employee->poste ?? '—' }}</td>

                                <td>
                                    <span class="badge bg-secondary">
                                        {{ ucfirst($employee->statut ?? '—') }}
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">
                                    Aucun employé enregistré.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <div class="col-lg-6">

        <div class="card h-100">

            <div class="card-header">
                <span class="fw-bold">
                    <i class="bi bi-person-vcard me-2 text-primary"></i>
                    Ressources informatiques
                </span>
            </div>

            <div class="table-responsive">

                <table class="table table-hover mb-0">

                    <thead>
                        <tr>
                            <th>Matricule</th>
                            <th>Nom</th>
                            <th>Département</th>
                            <th>Téléphone</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($site->ressources->take(8) as $ressource)

                            <tr>
                                <td>{{ $ressource->matricule }}</td>

                                <td>{{ $ressource->nom_complet }}</td>

                                <td>{{ $ressource->departement ?? '—' }}</td>

                                <td>{{ $ressource->telephone ?? '—' }}</td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">
                                    Aucune ressource enregistrée.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


{{-- STOCK --}}
<div class="card mb-4">

    <div class="card-header d-flex justify-content-between align-items-center">

        <span class="fw-bold">
            <i class="bi bi-box-seam me-2 text-primary"></i>
            Mouvements de stock
        </span>

        <a href="{{ route('stocks.index') }}?site_id={{ $site->id }}"
           class="btn btn-sm btn-outline-primary">
            Voir le stock
        </a>

    </div>

    <div class="table-responsive">

        <table class="table table-hover mb-0">

            <thead>
                <tr>
                    <th>Date</th>
                    <th>Équipement</th>
                    <th>Mouvement</th>
                    <th>Quantité</th>
                    <th>Motif</th>
                </tr>
            </thead>

            <tbody>

                @forelse($site->stocks->sortByDesc('date_mouvement')->take(8) as $stock)

                    <tr>

                        <td>
                            {{ $stock->date_mouvement?->format('d/m/Y') ?? '—' }}
                        </td>

                        <td>
                            {{ $stock->equipement?->marque ?? 'Équipement' }}
                            {{ $stock->equipement?->modele ?? '' }}
                        </td>

                        <td>
                            <span class="badge bg-{{ $stock->mouvement_badge }}">
                                {{ ucfirst($stock->mouvement) }}
                            </span>
                        </td>

                        <td>{{ $stock->quantite }}</td>

                        <td>{{ $stock->motif ?? '—' }}</td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">
                            Aucun mouvement de stock.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


{{-- INTERVENTIONS --}}
<div class="card mb-4">

    <div class="card-header d-flex justify-content-between align-items-center">

        <span class="fw-bold">
            <i class="bi bi-tools me-2 text-primary"></i>
            Maintenance et interventions
        </span>

        <a href="{{ route('interventions.index') }}?site_id={{ $site->id }}"
           class="btn btn-sm btn-outline-primary">
            Voir toutes les interventions
        </a>

    </div>

    <div class="table-responsive">

        <table class="table table-hover mb-0">

            <thead>
                <tr>
                    <th>N° Ticket</th>
                    <th>Titre</th>
                    <th>Type</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                    <th>Ouverture</th>
                </tr>
            </thead>

            <tbody>

                @forelse($site->interventions as $intervention)

                    <tr>

                        <td>
                            <code>{{ $intervention->numero_ticket }}</code>
                        </td>

                        <td>{{ $intervention->titre }}</td>

                        <td>{{ $intervention->type }}</td>

                        <td>
                            <span class="badge bg-{{ $intervention->priorite_badge }}">
                                {{ ucfirst($intervention->priorite) }}
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-{{ $intervention->statut_badge }}">
                                {{ ucfirst(str_replace('_', ' ', $intervention->statut)) }}
                            </span>
                        </td>

                        <td>
                            {{ $intervention->date_ouverture?->format('d/m/Y') ?? '—' }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Aucune intervention enregistrée.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


{{-- PIED DE PAGE --}}
<div class="text-center text-muted small py-3">
    <i class="bi bi-cpu me-1"></i>
    IT Operations Center — Supervision de l'infrastructure informatique
    <br>
    {{ $site->nom }} · {{ now()->format('d/m/Y H:i') }}
</div>

@endsection