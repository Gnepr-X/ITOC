<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">

<title>Fiche de restitution {{ $attribution->numero_fiche }}</title>

<style>
    @page {
        size: A4 portrait;
        margin: 15mm 15mm 20mm 15mm;
    }

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 0;
        font-family: DejaVu Sans, sans-serif;
        font-size: 10px;
        color: #263238;
        line-height: 1.5;
    }

    /* EN-TÊTE ENTREPRISE */

    .header {
        border-bottom: 3px solid #1a2035;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }

    .header-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .header-table td {
        border: none;
        vertical-align: middle;
        padding: 0;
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
        font-size: 15px;
        letter-spacing: 1px;
        color: #1a2035;
    }

    .company p {
        margin: 0;
        font-size: 9px;
        color: #64748b;
    }

    /* TITRE DU DOCUMENT */

    .document-title {
        text-align: center;
        margin-bottom: 22px;
    }

    .document-title h2 {
        margin: 0 0 10px 0;
        font-size: 14px;
        color: #1a2035;
    }

    .badge-fiche {
        display: inline-block;
        background: #1a2035;
        color: #ffffff;
        padding: 5px 14px;
        font-size: 10px;
    }

    /* SECTIONS */

    .section-title {
        background: #f1f5f9;
        padding: 7px 10px;
        font-weight: bold;
        color: #1a2035;
        margin-top: 17px;
        margin-bottom: 6px;
        border-left: 4px solid #1a2035;
        page-break-after: avoid;
    }

    /* TABLEAUX */

    table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        margin-top: 6px;
    }

    td {
        padding: 8px;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: top;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    td:first-child {
        width: 35%;
        color: #6b7280;
    }

    tr {
        page-break-inside: avoid;
    }

    /* ÉTAT DU MATÉRIEL */

    .etat-box {
        display: inline-block;
        padding: 4px 10px;
        font-weight: bold;
        font-size: 9px;
    }

    .etat-bon {
        background: #d1fae5;
        color: #065f46;
    }

    .etat-acceptable {
        background: #dbeafe;
        color: #1e40af;
    }

    .etat-endommagé {
        background: #fef3c7;
        color: #92400e;
    }

    .etat-hors_service {
        background: #fee2e2;
        color: #991b1b;
    }

    /* SIGNATURES */

    .signatures {
        width: 100%;
        margin-top: 65px;
        border-collapse: collapse;
        table-layout: fixed;
        page-break-inside: avoid;
    }

    .signatures td {
        width: 50%;
        text-align: center;
        vertical-align: top;
        padding: 8px 12px;
        border: none;
        word-wrap: break-word;
    }

    .signature-line {
        border-top: 1px solid #333333;
        padding-top: 8px;
    }

    .signature-name {
        margin-top: 30px;
        font-weight: bold;
    }

    /* PIED DE PAGE */

    .footer {
        position: fixed;
        bottom: -13mm;
        left: 0;
        right: 0;
        text-align: center;
        border-top: 1px solid #cbd5e1;
        padding-top: 5px;
        font-size: 8px;
        color: #64748b;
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
    Document généré automatiquement le {{ now()->format('d/m/Y à H:i') }}
</div>


<!-- EN-TÊTE ENTREPRISE -->

<div class="header">

    <table class="header-table">
        <tr>

            <td style="width: 40%;">

                @if($logoBase64)
                    <img src="{{ $logoBase64 }}"
                         class="logo"
                         alt="LEAN DISTRIBUTION">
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


<!-- TITRE DU DOCUMENT -->

<div class="document-title">

    <h2>FICHE DE RESTITUTION DE MATÉRIEL</h2>

    <span class="badge-fiche">
        Réf. {{ $attribution->numero_fiche }}
    </span>

</div>


<!-- MATÉRIEL RESTITUÉ -->

<div class="section-title">
    MATÉRIEL RESTITUÉ
</div>

<table>

    <tr>
        <td>Code inventaire</td>
        <td>
            <strong>
                {{ $attribution->equipement->code_inventaire ?? '—' }}
            </strong>
        </td>
    </tr>

    <tr>
        <td>Désignation</td>
        <td>
            {{ $attribution->equipement->designation ?? '—' }}
        </td>
    </tr>

    <tr>
        <td>Marque / Modèle</td>
        <td>
            {{ trim(($attribution->equipement->marque ?? '') . ' ' .
                    ($attribution->equipement->modele ?? '')) ?: '—' }}
        </td>
    </tr>

    <tr>
        <td>N° de série</td>
        <td>
            {{ $attribution->equipement->numero_serie ?? '—' }}
        </td>
    </tr>

</table>


<!-- RESTITUÉ PAR -->

<div class="section-title">
    RESTITUÉ PAR
</div>

<table>

    <tr>
        <td>Nom & Prénom</td>
        <td>
            <strong>
                {{ $attribution->ressource->nom_complet ?? '—' }}
            </strong>
        </td>
    </tr>

    <tr>
        <td>Matricule</td>
        <td>
            {{ $attribution->ressource->matricule ?? '—' }}
        </td>
    </tr>

    <tr>
        <td>Date d'attribution</td>
        <td>
            {{ $attribution->date_attribution
                ? $attribution->date_attribution->format('d/m/Y')
                : '—' }}
        </td>
    </tr>

</table>


<!-- DÉTAILS DE LA RESTITUTION -->

@if($attribution->restitution)

    <div class="section-title">
        DÉTAILS DE LA RESTITUTION
    </div>

    <table>

        <tr>
            <td>Date de restitution</td>
            <td>
                <strong>
                    {{ $attribution->restitution->date_restitution
                        ? $attribution->restitution->date_restitution->format('d/m/Y')
                        : '—' }}
                </strong>
            </td>
        </tr>

        <tr>
            <td>Reçu par</td>
            <td>
                {{ $attribution->restitution->recu_par ?? '—' }}
            </td>
        </tr>

        <tr>
            <td>État de retour</td>
            <td>

                <span class="etat-box etat-{{ $attribution->restitution->etat_retour }}">
                    {{ ucfirst(str_replace('_', ' ',
                        $attribution->restitution->etat_retour)) }}
                </span>

            </td>
        </tr>

        @if($attribution->restitution->observation)

            <tr>
                <td>Observations</td>
                <td>
                    {{ $attribution->restitution->observation }}
                </td>
            </tr>

        @endif

    </table>

@endif


<!-- SIGNATURES -->

<table class="signatures">

    <tr>

        <td>
            <div class="signature-line">

                <strong>RESTITUÉ PAR</strong>

                <div class="signature-name">
                    {{ $attribution->ressource->nom_complet ?? '—' }}
                </div>

            </div>
        </td>

        <td>
            <div class="signature-line">

                <strong>REÇU PAR</strong>

                <div class="signature-name">
                    {{ $attribution->restitution?->recu_par ?? '—' }}
                </div>

            </div>
        </td>

    </tr>

</table>

</body>
</html>