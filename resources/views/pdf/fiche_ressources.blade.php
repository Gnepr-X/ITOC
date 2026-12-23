<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">

<style>
    @page {
        size: A4 landscape;
        margin: 12mm 10mm 15mm 10mm;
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

    .table-ressources {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
        margin-top: 8px;
    }

    .table-ressources thead {
        display: table-header-group;
    }

    .table-ressources th {
        background: #1a2035;
        color: #ffffff;
        padding: 7px 5px;
        font-size: 8px;
        text-align: left;
        border: 1px solid #1a2035;
        vertical-align: middle;
        overflow-wrap: break-word;
        word-wrap: break-word;
    }

    .table-ressources td {
        padding: 6px 5px;
        border: 1px solid #dfe3e8;
        vertical-align: top;
        font-size: 8px;
        line-height: 1.4;
        overflow-wrap: break-word;
        word-wrap: break-word;
    }

    .table-ressources tbody tr:nth-child(even) {
        background: #f5f6f8;
    }

    .matricule {
        font-weight: bold;
        color: #1a2035;
    }

    .secondary {
        color: #6b7280;
        font-size: 7.5px;
    }

    .equip-list {
        font-size: 7.5px;
        color: #374151;
        margin-bottom: 3px;
        line-height: 1.4;
    }

    .empty {
        color: #9ca3af;
        text-align: center;
        padding: 15px !important;
    }

    .footer {
        position: fixed;
        bottom: -8mm;
        left: 0;
        right: 0;
        border-top: 1px solid #dfe3e8;
        padding-top: 5px;
        text-align: center;
        color: #9ca3af;
        font-size: 8px;
    }

    .footer strong {
        color: #1a2035;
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

{{-- EN-TÊTE DE L'ENTREPRISE --}}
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
<h1>FICHE DES RESSOURCES HUMAINES & ÉQUIPEMENTS ATTRIBUÉS</h1>

<p class="meta">
    {{ $site ? $site->nom . ' — ' . ($site->ville ?? '') : 'Tous les sites' }}
    &nbsp; | &nbsp;
    Généré le {{ now()->format('d/m/Y') }}
    &nbsp; | &nbsp;
    {{ $ressources->count() }} ressource(s)
</p>

{{-- TABLEAU DES RESSOURCES --}}
<table class="table-ressources">
    <thead>
        <tr>
            <th style="width: 3%;">N°</th>
            <th style="width: 7%;">Matricule</th>
            <th style="width: 20%;">Nom & Prénom</th>
            <th style="width: 12%;">Poste / Département</th>
            <th style="width: 13%;">Site</th>
            <th style="width: 18%;">Contact</th>
            <th style="width: 25%;">Équipements attribués</th>
        </tr>
    </thead>

    <tbody>
        @forelse($ressources as $r)

            @php
                $actifs = $r->attributions
                    ? $r->attributions->where('statut', 'actif')
                    : collect();
            @endphp

            <tr>
                {{-- N° --}}
                <td>
                    {{ $loop->iteration }}
                </td>

                {{-- MATRICULE --}}
                <td>
                    <span class="matricule">
                        {{ $r->matricule ?? '—' }}
                    </span>
                </td>

                {{-- NOM ET PRÉNOM --}}
                <td>
                    {{ $r->nom_complet ?? trim(($r->nom ?? '') . ' ' . ($r->prenom ?? '')) ?: '—' }}
                </td>

                {{-- POSTE ET DÉPARTEMENT --}}
                <td>
                    {{ $r->poste ?? '—' }}

                    @if($r->departement)
                        <br>
                        <span class="secondary">
                            {{ $r->departement }}
                        </span>
                    @endif
                </td>

                {{-- SITE --}}
                <td>
                    {{ optional($r->site)->nom ?? '—' }}
                </td>

                {{-- CONTACT --}}
                <td>
                    @if($r->email)
                        {{ $r->email }}
                    @endif

                    @if($r->telephone)
                        <br>{{ $r->telephone }}
                    @endif

                    @if(!$r->email && !$r->telephone)
                        —
                    @endif
                </td>

                {{-- ÉQUIPEMENTS ATTRIBUÉS --}}
                <td>
                    @forelse($actifs as $a)

                        @if($a->equipement)
                            <div class="equip-list">
                                <strong>{{ $a->equipement->code_inventaire ?? 'Code non renseigné' }}</strong>
                                — {{ $a->equipement->designation ?? 'Désignation non renseignée' }} 
                                {{ $a->equipement->modele ?? 'Modèle non renseigné' }} 
                                {{ $a->equipement->numero_serie ?? 'SN' }}
                            </div>
                        @else
                            <div class="equip-list">
                                Équipement non disponible
                            </div>
                        @endif

                    @empty
                        <span class="secondary">Aucun équipement attribué</span>
                    @endforelse
                </td>
            </tr>

        @empty
            <tr>
                <td colspan="6" class="empty">
                    Aucune ressource enregistrée.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

{{-- PIED DE PAGE --}}
<div class="footer">
    <strong>LEAN DISTRIBUTION</strong>
    &nbsp; | &nbsp;
    IT OPERATIONS CENTER
    &nbsp; | &nbsp;
    Fiche des ressources
    &nbsp; | &nbsp;
    {{ now()->format('d/m/Y H:i') }}
</div>

</body>
</html>