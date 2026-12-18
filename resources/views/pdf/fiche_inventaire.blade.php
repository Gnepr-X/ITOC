<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Inventaire des équipements</title>

<style>
    @page {
        size: A4 landscape;
        margin: 10mm 12mm 19mm 12mm;
    }

    body {
        margin: 0;
        padding: 0;
        font-family: DejaVu Sans, sans-serif;
        font-size: 8pt;
        color: #263238;
        line-height: 1.4;
    }

    table {
        border-collapse: collapse;
        border-spacing: 0;
    }

    /* ================= EN-TÊTE ================= */

    .header {
        border-bottom: 3px solid #1a2035;
        padding-bottom: 8px;
        margin-bottom: 12px;
    }

    .header-table {
        width: 100%;
    }

    .header-table td {
        vertical-align: middle;
    }

    .logo {
        width: 110px;
        height: auto;
    }

    .company {
        text-align: right;
    }

    .company h1 {
        margin: 0 0 3px 0;
        font-size: 15pt;
        letter-spacing: 1px;
        color: #1a2035;
    }

    .company p {
        margin: 0;
        font-size: 8pt;
        color: #64748b;
    }

    /* ================= TITRE ================= */

    .document-title {
        text-align: center;
        margin-bottom: 10px;
    }

    .document-title h2 {
        margin: 0 0 6px 0;
        font-size: 13pt;
        letter-spacing: 0.5px;
        color: #1a2035;
    }

    .meta {
        font-size: 8pt;
        color: #64748b;
    }

    .meta strong {
        color: #1a2035;
    }

    /* ================= STATISTIQUES ================= */

    table.stats {
        width: 100%;
        margin: 8px 0 6px 0;
    }

    /* La bordure blanche épaisse crée l'espace entre les cartes
       sans dépasser la largeur de la page */
    table.stats td {
        width: 20%;
        padding: 8px 4px;
        text-align: center;
        background: #f8fafc;
        border-left: 4px solid #ffffff;
        border-right: 4px solid #ffffff;
        border-top: 3px solid #1a2035;
    }

    table.stats td.s-dispo   { border-top-color: #10b981; }
    table.stats td.s-attr    { border-top-color: #3b82f6; }
    table.stats td.s-repar   { border-top-color: #f59e0b; }
    table.stats td.s-hors    { border-top-color: #ef4444; }

    .stat-number {
        font-size: 16pt;
        font-weight: bold;
        color: #1a2035;
    }

    .stat-label {
        margin-top: 2px;
        font-size: 7pt;
        letter-spacing: 0.5px;
        color: #64748b;
    }

    /* ================= SECTIONS (SITES) ================= */

    .section-title {
        background: #e8eaf6;
        color: #1a2035;
        padding: 6px 10px;
        font-size: 9pt;
        font-weight: bold;
        letter-spacing: 0.5px;
        border-left: 4px solid #1a2035;
        margin-top: 12px;
        margin-bottom: 5px;
        page-break-after: avoid;
    }

    /* ================= TABLEAU INVENTAIRE ================= */

    table.inventory {
        width: 100%;
        margin-bottom: 6px;
    }

    table.inventory thead {
        display: table-header-group;
    }

    table.inventory th {
        background: #1a2035;
        color: #ffffff;
        padding: 6px 5px;
        font-size: 7.5pt;
        text-align: left;
        font-weight: bold;
    }

    table.inventory td {
        padding: 6px 5px;
        border-bottom: 1px solid #e2e8f0;
        font-size: 7.5pt;
        vertical-align: middle;
        word-wrap: break-word;
    }

    table.inventory tbody tr:nth-child(even) {
        background: #f8fafc;
    }

    table.inventory tr {
        page-break-inside: avoid;
    }

    td.code {
        font-weight: bold;
        color: #1a2035;
    }

    /* ================= BADGES DE STATUT ================= */

    .badge {
        display: inline-block;
        padding: 2px 6px;
        font-size: 6.5pt;
        font-weight: bold;
        border-radius: 3px;
    }

    .badge-disponible    { background: #d1fae5; color: #065f46; }
    .badge-attribue      { background: #dbeafe; color: #1e40af; }
    .badge-en_reparation { background: #fef3c7; color: #92400e; }
    .badge-hors_service  { background: #fee2e2; color: #991b1b; }
    .badge-autre         { background: #e2e8f0; color: #334155; }

    .empty {
        text-align: center;
        padding: 18px;
        color: #64748b;
        font-style: italic;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    /* ================= PIED DE PAGE ================= */

    .footer {
        position: fixed;
        bottom: -14mm;
        left: 0;
        right: 0;
        border-top: 1px solid #cbd5e1;
        padding-top: 5px;
        font-size: 7pt;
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

    $total       = $equipements->count();
    $disponibles = $equipements->where('statut', 'disponible')->count();
    $attribues   = $equipements->where('statut', 'attribue')->count();
    $reparation  = $equipements->where('statut', 'en_reparation')->count();
    $horsService = $equipements->where('statut', 'hors_service')->count();

    $bySite = $equipements->groupBy(
        fn($e) => $e->site?->nom ?? 'Site non renseigné'
    );
@endphp

<!-- PIED DE PAGE (la numérotation "Page X sur Y" est ajoutée depuis le contrôleur) -->
<div class="footer">
    LEAN DISTRIBUTION — IT OPERATIONS CENTER
    &nbsp;|&nbsp;
    Inventaire généré automatiquement le {{ now()->format('d/m/Y à H:i') }}
</div>

<!-- EN-TÊTE -->
<div class="header">
    <table class="header-table">
        <tr>
            <td style="width: 40%;">
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" class="logo" alt="LEAN DISTRIBUTION">
                @else
                    <strong>LEAN DISTRIBUTION</strong>
                @endif
            </td>

            <td style="width: 60%;" class="company">
                <h1>LEAN DISTRIBUTION</h1>
                <p>Direction des Systèmes d'Information</p>
                <p>IT OPERATIONS CENTER</p>
            </td>
        </tr>
    </table>
</div>

<!-- TITRE -->
<div class="document-title">
    <h2>FICHE D'INVENTAIRE DES ÉQUIPEMENTS</h2>

    <div class="meta">
        Généré le <strong>{{ now()->format('d/m/Y à H:i') }}</strong>
        &nbsp;|&nbsp;
        @if($site)
            Site : <strong>{{ $site->nom }}@if($site->ville) ({{ $site->ville }})@endif</strong>
        @else
            <strong>Ensemble des sites</strong>
        @endif
    </div>
</div>

<!-- STATISTIQUES -->
<table class="stats">
    <tr>
        <td>
            <div class="stat-number">{{ $total }}</div>
            <div class="stat-label">TOTAL ÉQUIPEMENTS</div>
        </td>

        <td class="s-dispo">
            <div class="stat-number">{{ $disponibles }}</div>
            <div class="stat-label">DISPONIBLES</div>
        </td>

        <td class="s-attr">
            <div class="stat-number">{{ $attribues }}</div>
            <div class="stat-label">ATTRIBUÉS</div>
        </td>

        <td class="s-repar">
            <div class="stat-number">{{ $reparation }}</div>
            <div class="stat-label">EN RÉPARATION</div>
        </td>

        <td class="s-hors">
            <div class="stat-number">{{ $horsService }}</div>
            <div class="stat-label">HORS SERVICE</div>
        </td>
    </tr>
</table>

<!-- INVENTAIRE PAR SITE -->
@if($equipements->isEmpty())

    <div class="empty">
        Aucun équipement trouvé pour cet inventaire.
    </div>

@else

    @foreach($bySite as $siteName => $items)

        <div class="section-title">
            {{ strtoupper($siteName) }} — {{ $items->count() }} équipement(s)
        </div>

        <table class="inventory">

            <colgroup>
                <col style="width: 12%;">
                <col style="width: 14%;">
                <col style="width: 9%;">
                <col style="width: 18%;">
                <col style="width: 14%;">
                <col style="width: 10%;">
                <col style="width: 14%;">
                <col style="width: 9%;">
            </colgroup>

            <thead>
                <tr>
                    <th>Code inventaire</th>
                    <th>Désignation</th>
                    <th>Type</th>
                    <th>Marque / Modèle</th>
                    <th>N° Série</th>
                    <th>Statut</th>
                    <th>Attribué à</th>
                    <th>Acquisition</th>
                </tr>
            </thead>

            <tbody>
                @foreach($items as $eq)

                    @php
                        $attr = $eq->attributions->firstWhere('statut', 'actif');

                        $beneficiaire = $attr
                            ? trim(
                                ($attr->ressource?->nom ?? '') . ' ' .
                                ($attr->ressource?->prenom ?? '')
                            )
                            : '';

                        $beneficiaire = $beneficiaire ?: '—';

                        $statut = $eq->statut ?? 'autre';

                        $badgeClass = in_array($statut, [
                            'disponible',
                            'attribue',
                            'en_reparation',
                            'hors_service',
                        ]) ? 'badge-' . $statut : 'badge-autre';
                    @endphp

                    <tr>
                        <td class="code">{{ $eq->code_inventaire ?? '—' }}</td>
                        <td>{{ $eq->designation ?? '—' }}</td>
                        <td>{{ ucfirst($eq->type ?? '—') }}</td>
                        <td>{{ trim(($eq->marque ?? '') . ' ' . ($eq->modele ?? '')) ?: '—' }}</td>
                        <td>{{ $eq->numero_serie ?? '—' }}</td>
                        <td>
                            <span class="badge {{ $badgeClass }}">
                                {{ ucfirst(str_replace('_', ' ', $statut)) }}
                            </span>
                        </td>
                        <td>{{ $beneficiaire }}</td>
                        <td>{{ $eq->date_acquisition?->format('d/m/Y') ?? '—' }}</td>
                    </tr>

                @endforeach
            </tbody>

        </table>

    @endforeach

@endif

</body>
</html>