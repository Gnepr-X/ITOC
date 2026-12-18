<!DOCTYPE html>

<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Rapport des interventions</title>

<style>
    @page {
        size: A4 landscape;
        margin: 12mm 10mm 17mm 10mm;
    }

    * {
        box-sizing: border-box;
    }

    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 9px;
        color: #263238;
        margin: 0;
        padding: 0;
    }

    .header {
        width: 100%;
        border-bottom: 3px solid #1a2035;
        padding-bottom: 9px;
        margin-bottom: 14px;
    }

    .header-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .header-table td {
        border: none;
        padding: 2px;
        vertical-align: middle;
    }

    .logo {
        width: 90px;
        max-height: 65px;
    }

    .company {
        text-align: right;
        color: #1a2035;
        font-size: 10px;
        line-height: 1.5;
    }

    .company strong {
        font-size: 13px;
    }

    h1 {
        color: #1a2035;
        font-size: 14px;
        text-align: center;
        margin: 14px 0 6px 0;
    }

    .meta {
        color: #6b7280;
        font-size: 9px;
        text-align: center;
        margin: 0 0 12px 0;
    }

    .table-interventions {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
        margin-top: 8px;
    }

    .table-interventions thead {
        display: table-header-group;
    }

    .table-interventions tr {
        page-break-inside: avoid;
    }

    .table-interventions th {
        background: #1a2035;
        color: #ffffff;
        padding: 7px 3px;
        font-size: 8px;
        text-align: center;
        border: 1px solid #1a2035;
        vertical-align: middle;
        overflow-wrap: break-word;
        word-wrap: break-word;
    }

    .table-interventions td {
        padding: 6px 3px;
        border: 1px solid #dfe3e8;
        vertical-align: middle;
        font-size: 8px;
        overflow-wrap: break-word;
        word-wrap: break-word;
    }

    .table-interventions tbody tr:nth-child(even) {
        background: #f3f5f8;
    }

    .col-numero { width: 4%; }
    .col-ticket { width: 9%; }
    .col-titre { width: 14%; }
    .col-type { width: 8%; }
    .col-site { width: 11%; }
    .col-ressource { width: 12%; }
    .col-priorite { width: 8%; }
    .col-statut { width: 9%; }
    .col-ouverture { width: 8%; }
    .col-resolution { width: 8%; }
    .col-duree { width: 9%; }

    .center {
        text-align: center;
    }

    .ticket {
        font-weight: bold;
        color: #1a2035;
    }

    .badge {
        display: inline-block;
        padding: 3px 4px;
        font-size: 7px;
        font-weight: bold;
    }

    .p-critique {
        background: #fee2e2;
        color: #991b1b;
    }

    .p-haute {
        background: #fef3c7;
        color: #92400e;
    }

    .p-normale {
        background: #dbeafe;
        color: #1e40af;
    }

    .p-basse {
        background: #f3f4f6;
        color: #374151;
    }

    .s-ouvert {
        color: #dc2626;
        font-weight: bold;
    }

    .s-en_cours {
        color: #d97706;
        font-weight: bold;
    }

    .s-resolu {
        color: #16a34a;
        font-weight: bold;
    }

    .s-ferme {
        color: #6b7280;
        font-weight: bold;
    }

    .empty {
        text-align: center;
        padding: 20px !important;
        color: #9ca3af;
    }

    .footer {
        position: fixed;
        bottom: -10mm;
        left: 0;
        right: 0;
        text-align: center;
        font-size: 8px;
        color: #9ca3af;
        border-top: 1px solid #e5e7eb;
        padding-top: 5px;
    }

    .page-number:after {
        content: counter(page);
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

{{-- EN-TÊTE ENTREPRISE --}}

<div class="header">
    <table class="header-table">
        <tr>
            <td style="width: 25%;">
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" class="logo" alt="Logo LEAN DISTRIBUTION">
                @endif
            </td>

        <td style="width: 75%;">
            <div class="company">
                <strong>LEAN DISTRIBUTION</strong><br>
                Direction des Systèmes d'Information<br>
                IT OPERATIONS CENTER
            </div>
        </td>
    </tr>
</table>

</div>

{{-- TITRE --}}

<h1>RAPPORT DES INTERVENTIONS</h1>

<p class="meta">
    Tous les sites
    &nbsp; | &nbsp;
    Généré le {{ now()->format('d/m/Y à H:i') }}
    &nbsp; | &nbsp;
    {{ $interventions->count() }} intervention(s)
</p>

{{-- TABLEAU DES INTERVENTIONS --}}

<table class="table-interventions">

<thead>
    <tr>
        <th class="col-numero">N°</th>
        <th class="col-ticket">N° Ticket</th>
        <th class="col-titre">Titre</th>
        <th class="col-type">Type</th>
        <th class="col-site">Site</th>
        <th class="col-ressource">Ressource</th>
        <th class="col-priorite">Priorité</th>
        <th class="col-statut">Statut</th>
        <th class="col-ouverture">Ouverture</th>
        <th class="col-resolution">Résolution</th>
        <th class="col-duree">Durée</th>
    </tr>
</thead>

<tbody>
    @forelse($interventions as $i)

    <tr>
        <td class="center">{{ $loop->iteration }}</td>

        <td class="ticket center">
            {{ $i->numero_ticket ?? '—' }}
        </td>

        <td>
            {{ Str::limit($i->titre ?? '—', 45) }}
        </td>

        <td class="center">
            {{ ucfirst($i->type ?? '—') }}
        </td>

        <td>
            {{ $i->site?->nom ?? '—' }}
        </td>

        <td>
            {{ $i->ressource?->nom_complet ?? '—' }}
        </td>

        <td class="center">
            <span class="badge p-{{ $i->priorite ?? 'normale' }}">
                {{ ucfirst($i->priorite ?? 'normale') }}
            </span>
        </td>

        <td class="center">
            <span class="s-{{ $i->statut ?? '' }}">
                {{ ucfirst(str_replace('_', ' ', $i->statut ?? '—')) }}
            </span>
        </td>

        <td class="center">
            {{ $i->date_ouverture?->format('d/m/Y') ?? '—' }}
        </td>

        <td class="center">
            {{ $i->date_resolution?->format('d/m/Y') ?? '—' }}
        </td>

        <td class="center">
            {{ $i->duree ?? '—' }}
        </td>
    </tr>

    @empty

    <tr>
        <td colspan="11" class="empty">
            Aucune intervention enregistrée.
        </td>
    </tr>

    @endforelse
</tbody>

</table>

{{-- PIED DE PAGE --}}

<div class="footer">
    LEAN DISTRIBUTION — IT OPERATIONS CENTER |
    Rapport des interventions |
    Page <span class="page-number"></span>
</div>

</body>
</html>