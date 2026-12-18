<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">

<title>Fiche des accès Internet - {{ $site->nom }}</title>

<style>
    @page {
        size: A4 landscape;
        margin: 12mm 12mm 19mm 12mm;
    }

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 0;
        font-family: DejaVu Sans, sans-serif;
        font-size: 9px;
        color: #263238;
        line-height: 1.4;
    }

    /* EN-TÊTE ENTREPRISE */

    .header {
        border-bottom: 3px solid #1a2035;
        padding-bottom: 10px;
        margin-bottom: 18px;
    }

    .header-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .header-table td {
        border: none;
        padding: 0;
        vertical-align: middle;
    }

    .logo {
        width: 105px;
        height: auto;
    }

    .company {
        text-align: right;
    }

    .company h1 {
        margin: 0 0 3px 0;
        font-size: 15px;
        letter-spacing: 1px;
        color: #1a2035;
    }

    .company p {
        margin: 0;
        font-size: 8px;
        color: #64748b;
    }

    /* TITRE */

    .document-title {
        text-align: center;
        margin-bottom: 14px;
    }

    .document-title h2 {
        margin: 0 0 5px 0;
        font-size: 14px;
        color: #1a2035;
    }

    .meta {
        font-size: 9px;
        color: #64748b;
    }

    .meta strong {
        color: #1a2035;
    }

    /* AVERTISSEMENT */

    .warning {
        background: #fef9c3;
        border: 1px solid #fde68a;
        padding: 8px 10px;
        font-size: 9px;
        color: #78350f;
        margin-bottom: 12px;
    }

    /* TABLEAU */

    table.access-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        margin-top: 8px;
    }

    .access-table thead {
        display: table-header-group;
    }

    .access-table th {
        background: #1a2035;
        color: #ffffff;
        padding: 8px 5px;
        font-size: 8px;
        text-align: left;
        vertical-align: middle;
    }

    .access-table td {
        padding: 8px 5px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 8px;
        vertical-align: middle;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    .access-table tr {
        page-break-inside: avoid;
    }

    .access-table tbody tr:nth-child(even) {
        background: #f8fafc;
    }

    /* BADGES OPERATEURS */

    .badge {
        display: inline-block;
        padding: 3px 5px;
        font-size: 7px;
        font-weight: bold;
    }

    .op-orange {
        background: #fff7ed;
        color: #c2410c;
    }

    .op-mtn {
        background: #fefce8;
        color: #a16207;
    }

    .op-autre {
        background: #e2e8f0;
        color: #334155;
    }

    /* TYPES D'EQUIPEMENTS */

    .type-box {
        background: #dbeafe;
        color: #1e40af;
    }

    .type-point {
        background: #dcfce7;
        color: #166534;
    }

    .type-autre {
        background: #e2e8f0;
        color: #334155;
    }

    /* MOTS DE PASSE */

    .pwd {
        font-family: DejaVu Sans Mono, monospace;
        font-size: 7px;
        word-wrap: break-word;
    }

    /* STATUT */

    .status {
        font-weight: bold;
        font-size: 7px;
    }

    .status-actif {
        color: #059669;
    }

    .status-inactif {
        color: #dc2626;
    }

    .status-autre {
        color: #64748b;
    }

    /* AUCUN ACCES */

    .empty {
        text-align: center;
        padding: 20px;
        color: #64748b;
        font-style: italic;
        border: 1px solid #e5e7eb;
    }

    /* PIED DE PAGE */

    .footer {
        position: fixed;
        bottom: -13mm;
        left: 0;
        right: 0;
        border-top: 1px solid #cbd5e1;
        padding-top: 5px;
        font-size: 8px;
        color: #64748b;
        text-align: center;
    }

</style>
</head>

<body>

@php

    $logoPath = public_path('img/Image1.png');

    $logoBase64 = file_exists($logoPath)
        ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
        : null;

@endphp


<!-- PIED DE PAGE -->

<div class="footer">
    LEAN DISTRIBUTION — IT OPERATIONS CENTER
    &nbsp;|&nbsp;
    Document confidentiel généré le {{ now()->format('d/m/Y à H:i') }}
</div>


<!-- EN-TÊTE ENTREPRISE -->

<div class="header">

    <table class="header-table">
        <tr>

            <td style="width:40%;">

                @if($logoBase64)

                    <img src="{{ $logoBase64 }}"
                         class="logo"
                         alt="LEAN DISTRIBUTION">

                @else

                    <strong>LEAN DISTRIBUTION</strong>

                @endif

            </td>

            <td style="width:60%;" class="company">

                <h1>LEAN DISTRIBUTION</h1>

                <p>Direction des Systèmes d'Information</p>

                <p>IT OPERATIONS CENTER</p>

            </td>

        </tr>
    </table>

</div>


<!-- TITRE DU DOCUMENT -->

<div class="document-title">

    <h2>FICHE DES ACCÈS INTERNET ET WI-FI</h2>

    <div class="meta">

        Site :
        <strong>{{ strtoupper($site->nom) }}</strong>

        @if($site->ville)
            &nbsp;|&nbsp;
            Localité : <strong>{{ $site->ville }}</strong>
        @endif

        @if($site->adresse)
            &nbsp;|&nbsp;
            Adresse : <strong>{{ $site->adresse }}</strong>
        @endif

        <br>

        Généré le :
        <strong>{{ now()->format('d/m/Y à H:i') }}</strong>

    </div>

</div>


<!-- AVERTISSEMENT CONFIDENTIALITE -->

<div class="warning">

    <strong>DOCUMENT CONFIDENTIEL :</strong>

    Les informations relatives aux réseaux Wi-Fi et les mots de passe
    contenus dans ce document sont réservés au personnel informatique
    autorisé. Toute divulgation à des tiers non autorisés est interdite.

</div>


<!-- TABLEAU DES ACCES -->

<table class="access-table">

    <colgroup>
        <col style="width:9%;">
        <col style="width:12%;">
        <col style="width:13%;">
        <col style="width:15%;">
        <col style="width:19%;">
        <col style="width:12%;">
        <col style="width:10%;">
        <col style="width:10%;">
    </colgroup>

    <thead>

        <tr>

            <th>Opérateur</th>

            <th>Type équipement</th>

            <th>Nom BOX / Équipement</th>

            <th>SSID (Réseau)</th>

            <th>Mot de passe</th>

            <th>Adresse IP</th>

            <th>Statut</th>

            <th>Installation</th>

        </tr>

    </thead>

    <tbody>

        @forelse($accesWifis as $wifi)

            @php

                $operateur = strtoupper($wifi->operateur ?? 'AUTRE');

                $operateurClass = match($operateur) {
                    'ORANGE' => 'op-orange',
                    'MTN' => 'op-mtn',
                    default => 'op-autre',
                };

                $type = strtoupper($wifi->type_equipement ?? '');

                $typeClass = match($type) {
                    'BOX' => 'type-box',
                    'POINT_ACCES' => 'type-point',
                    default => 'type-autre',
                };

                $typeLabel = match($type) {
                    'BOX' => 'BOX / VSAT',
                    'POINT_ACCES' => 'POINT D\'ACCÈS',
                    default => $type ?: 'NON PRÉCISÉ',
                };

                $statut = strtolower($wifi->statut ?? '');

                $statusClass = match($statut) {
                    'actif' => 'status-actif',
                    'inactif' => 'status-inactif',
                    default => 'status-autre',
                };

            @endphp

            <tr>

                <td>
                    <span class="badge {{ $operateurClass }}">
                        {{ $operateur }}
                    </span>
                </td>

                <td>
                    <span class="badge {{ $typeClass }}">
                        {{ $typeLabel }}
                    </span>
                </td>

                <td>
                    <strong>
                        {{ $wifi->nom_box ?? '—' }}
                    </strong>
                </td>

                <td>
                    {{ $wifi->ssid ?? '—' }}
                </td>

                <td>
                    @can('acces-wifis.password.view')
                        <span class="pwd">
                            {{ $wifi->mot_de_passe ?? '—' }}
                        </span>
                    @else
                        <span style="color:#dc2626; font-weight:bold;">
                            CONFIDENTIEL
                        </span>
                    @endcan
                </td>

                <td>
                    {{ $wifi->adresse_ip ?? '—' }}
                </td>

                <td>
                    <span class="status {{ $statusClass }}">
                        {{ ucfirst($statut ?: 'Non renseigné') }}
                    </span>
                </td>

                <td>
                    {{ $wifi->date_installation?->format('d/m/Y') ?? '—' }}
                </td>

            </tr>

        @empty

            <tr>
                <td colspan="8" class="empty">
                    Aucun accès Internet ou Wi-Fi enregistré pour ce site.
                </td>
            </tr>

        @endforelse

    </tbody>

</table>

</body>
</html>