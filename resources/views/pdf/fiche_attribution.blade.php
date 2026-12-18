<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Fiche d'attribution {{ $attribution->numero_fiche }}</title>

<style>
    @page {
        size: A4 portrait;
        margin: 12mm 14mm 20mm 14mm;
    }

    body {
        margin: 0;
        padding: 0;
        font-family: DejaVu Sans, sans-serif;
        font-size: 9pt;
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
        margin-bottom: 14px;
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
        margin-bottom: 14px;
    }

    .document-title h2 {
        margin: 0 0 8px 0;
        font-size: 13pt;
        letter-spacing: 0.5px;
        color: #1a2035;
    }

    .reference {
        display: inline-block;
        background: #1a2035;
        color: #ffffff;
        padding: 6px 18px;
        font-size: 10pt;
        font-weight: bold;
        letter-spacing: 1px;
    }

    .meta {
        margin-top: 9px;
        font-size: 8pt;
        color: #64748b;
    }

    .meta strong {
        color: #1a2035;
    }

    /* ================= SECTIONS ================= */

    .section-title {
        background: #e8eaf6;
        color: #1a2035;
        padding: 6px 10px;
        font-size: 9pt;
        font-weight: bold;
        letter-spacing: 0.5px;
        border-left: 4px solid #1a2035;
        margin-top: 14px;
        margin-bottom: 6px;
    }

    /* ================= BÉNÉFICIAIRE ================= */

    table.info {
        width: 100%;
    }

    table.info td {
        padding: 6px 8px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 9pt;
    }

    table.info td.label {
        width: 32%;
        color: #64748b;
    }

    table.info td.value {
        font-weight: bold;
        color: #1a2035;
    }

    /* ================= MATÉRIEL ================= */

    table.material {
        width: 100%;
    }

    table.material th {
        background: #1a2035;
        color: #ffffff;
        padding: 7px 6px;
        font-size: 7.5pt;
        text-align: left;
        font-weight: bold;
    }

    table.material td {
        padding: 8px 6px;
        border-bottom: 1px solid #e5e7eb;
        border-left: 1px solid #f1f5f9;
        font-size: 8pt;
        vertical-align: middle;
        word-wrap: break-word;
    }

    table.material td.code {
        font-weight: bold;
        color: #1a2035;
    }

    table.material tbody tr {
        background: #f8fafc;
    }

    /* ================= QR CODE ================= */

    .qr {
        text-align: center;
        margin-top: 12px;
    }

    .qr img {
        width: 80px;
        height: 80px;
    }

    .qr p {
        margin: 3px 0 0 0;
        font-size: 7pt;
        color: #64748b;
    }

    /* ================= OBSERVATIONS ================= */

    .observation {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #94a3b8;
        padding: 8px 10px;
        font-size: 8.5pt;
        color: #334155;
    }

    /* ================= ENGAGEMENT ================= */

    .engagement {
        margin-top: 14px;
        padding: 8px 10px;
        border: 1px solid #e2e8f0;
        font-size: 7.5pt;
        color: #64748b;
        text-align: justify;
    }

    /* ================= CONDITIONS GÉNÉRALES D'UTILISATION ================= */

    .cgu-page {
        page-break-before: always;
    }

    .cgu-intro {
        font-size: 8pt;
        color: #64748b;
        text-align: justify;
        margin-bottom: 8px;
    }

    .cgu-article {
        margin-bottom: 7px;
        page-break-inside: avoid;
    }

    .cgu-article h4 {
        margin: 0 0 2px 0;
        font-size: 8.5pt;
        color: #1a2035;
    }

    .cgu-article p {
        margin: 0;
        font-size: 8pt;
        color: #334155;
        text-align: justify;
        line-height: 1.45;
    }

    .cgu-article ul {
        margin: 2px 0 0 0;
        padding-left: 16px;
    }

    .cgu-article li {
        font-size: 8pt;
        color: #334155;
        text-align: justify;
        line-height: 1.45;
    }

    .cgu-accept {
        margin-top: 10px;
        padding: 8px 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #1a2035;
        font-size: 8pt;
        color: #1a2035;
        font-weight: bold;
        text-align: justify;
        page-break-inside: avoid;
    }

    /* ================= SIGNATURES (dernière page) ================= */

    table.signatures {
        width: 100%;
        margin-top: 16px;
        page-break-inside: avoid;
    }

    table.signatures td {
        width: 50%;
        vertical-align: top;
        padding: 0 8px;
    }

    .signature-box {
        border: 1px solid #cbd5e1;
        padding: 8px 10px;
        height: 85px;
    }

    .signature-label {
        font-size: 8pt;
        color: #1a2035;
        font-weight: bold;
        letter-spacing: 0.5px;
        margin-bottom: 3px;
    }

    .signature-name {
        font-size: 9pt;
        font-weight: bold;
        color: #334155;
    }

    .signature-hint {
        font-size: 7pt;
        color: #94a3b8;
        margin-top: 3px;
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

    $qrPath = $attribution->equipement && $attribution->equipement->qr_code
        ? storage_path('app/public/' . $attribution->equipement->qr_code)
        : null;

    $qrBase64 = $qrPath && file_exists($qrPath)
        ? 'data:image/svg+xml;base64,' . base64_encode(file_get_contents($qrPath))
        : null;
@endphp

<!-- PIED DE PAGE (la numérotation "Page X sur Y" est ajoutée depuis le contrôleur) -->
<div class="footer">
    LEAN DISTRIBUTION — IT OPERATIONS CENTER
    &nbsp;|&nbsp;
    Document généré le {{ now()->format('d/m/Y à H:i') }}
</div>

<!-- EN-TÊTE ENTREPRISE -->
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
                <p>Gestion du parc informatique</p>
            </td>
        </tr>
    </table>
</div>

<!-- TITRE DU DOCUMENT -->
<div class="document-title">
    <h2>FICHE D'ATTRIBUTION DE MATÉRIEL INFORMATIQUE</h2>

    <div class="reference">N° {{ $attribution->numero_fiche }}</div>

    <div class="meta">
        Date :
        <strong>{{ \Carbon\Carbon::parse($attribution->date_attribution)->format('d/m/Y') }}</strong>
        &nbsp;|&nbsp;
        Attribué par :
        <strong>{{ $attribution->attribue_par ?? 'Non renseigné' }}</strong>
        &nbsp;|&nbsp;
        Site :
        <strong>{{ $attribution->site->nom ?? 'Non renseigné' }}</strong>
    </div>
</div>

<!-- 01 — BÉNÉFICIAIRE -->
<div class="section-title">01 — INFORMATIONS DU BÉNÉFICIAIRE</div>

<table class="info">
    <tr>
        <td class="label">Nom et prénom</td>
        <td class="value">
            {{ $attribution->ressource->nom ?? '' }}
            {{ $attribution->ressource->prenom ?? '' }}
        </td>
    </tr>

    <tr>
        <td class="label">Matricule</td>
        <td class="value" style="color: red;">{{ $attribution->ressource->matricule ?? '—' }}</td>
    </tr>

    <tr>
        <td class="label">Fonction / Poste</td>
        <td class="value">{{ $attribution->ressource->poste ?? '—' }}</td>
    </tr>

    @if($attribution->ressource && $attribution->ressource->departement)
    <tr>
        <td class="label">Département</td>
        <td class="value">{{ $attribution->ressource->departement }}</td>
    </tr>
    @endif

    @if($attribution->ressource && $attribution->ressource->email)
    <tr>
        <td class="label">Adresse e-mail</td>
        <td class="value"  style="color: blue;">{{ $attribution->ressource->email }}</td>
    </tr>
    @endif

    @if($attribution->ressource && $attribution->ressource->telephone)
    <tr>
        <td class="label">Téléphone</td>
        <td class="value">{{ $attribution->ressource->telephone }}</td>
    </tr>
    @endif
</table>

<!-- 02 — MATÉRIEL -->
<div class="section-title">02 — MATÉRIEL INFORMATIQUE ATTRIBUÉ</div>

<table class="material">
    <colgroup>
        <col style="width: 17%;">
        <col style="width: 18%;">
        <col style="width: 13%;">
        <col style="width: 26%;">
        <col style="width: 26%;">
    </colgroup>

    <thead>
        <tr>
            <th>Code inventaire</th>
            <th>Désignation</th>
            <th>Type</th>
            <th>Marque / Modèle</th>
            <th>N° Série</th>
        </tr>
    </thead>

    <tbody>
        @if($attribution->equipement)
        <tr>
            <td class="code">{{ $attribution->equipement->code_inventaire }}</td>
            <td>{{ $attribution->equipement->designation }}</td>
            <td>{{ ucfirst($attribution->equipement->type ?? '') }}</td>
            <td>
                {{ $attribution->equipement->marque }}
                {{ $attribution->equipement->modele }}
            </td>
            <td>{{ $attribution->equipement->numero_serie ?? '—' }}</td>
        </tr>
        @endif
    </tbody>
</table>

<!-- QR CODE -->
@if($qrBase64)
<div class="qr">
    <img src="{{ $qrBase64 }}" alt="QR Code du matériel">
    <p>QR Code du matériel informatique</p>
</div>
@endif

<!-- 03 — OBSERVATIONS -->
@if($attribution->observation)
<div class="section-title">03 — OBSERVATIONS</div>

<div class="observation">
    {{ $attribution->observation }}
</div>
@endif

<!-- ENGAGEMENT -->
<div class="engagement">
    Le bénéficiaire reconnaît avoir reçu le matériel désigné ci-dessus en bon état de
    fonctionnement, sauf mention contraire dans les observations. Il déclare avoir pris
    connaissance des <strong>Conditions Générales d'Utilisation</strong> figurant en page
    suivante et s'engage à les respecter. Les signatures des parties figurent en
    <strong>dernière page</strong> du présent document.
</div>

<!-- ================= PAGE 2 : CONDITIONS GÉNÉRALES D'UTILISATION ================= -->
<div class="cgu-page">

    <div class="section-title" style="margin-top: 0;">
        04 — CONDITIONS GÉNÉRALES D'UTILISATION DU MATÉRIEL INFORMATIQUE
    </div>

    <p class="cgu-intro">
        Les présentes conditions encadrent l'utilisation du matériel informatique mis à
        disposition par LEAN DISTRIBUTION (ci-après « l'Entreprise ») au bénéficiaire désigné
        sur la fiche n° {{ $attribution->numero_fiche }}. Elles s'appliquent dès la remise
        du matériel et jusqu'à sa restitution.
    </p>

    <div class="cgu-article">
        <h4>Article 1 — Objet et propriété</h4>
        <p>
            Le matériel est confié au bénéficiaire à titre strictement professionnel et
            temporaire. Il reste la propriété exclusive de l'Entreprise. Le bénéficiaire ne
            peut ni le prêter, ni le louer, ni le céder, ni le mettre en gage, ni le confier
            à un tiers, y compris à un membre de sa famille.
        </p>
    </div>

    <div class="cgu-article">
        <h4>Article 2 — Usage conforme</h4>
        <p>Le bénéficiaire s'engage à utiliser le matériel :</p>
        <ul>
            <li>exclusivement dans le cadre de ses fonctions et des missions confiées par l'Entreprise ;</li>
            <li>avec soin, conformément à sa destination et aux recommandations du fabricant ;</li>
            <li>sans y connecter de périphériques ou supports non autorisés, ni en modifier la configuration matérielle ou logicielle.</li>
        </ul>
    </div>

    <div class="cgu-article">
        <h4>Article 3 — Logiciels et licences</h4>
        <p>
            Seuls les logiciels installés ou validés par le service informatique peuvent être
            utilisés. Il est interdit d'installer des logiciels piratés, non licenciés ou
            étrangers à l'activité de l'Entreprise, et de désactiver l'antivirus, le
            pare-feu ou toute mesure de protection en place.
        </p>
    </div>

    <div class="cgu-article">
        <h4>Article 4 — Sécurité et confidentialité des données</h4>
        <p>
            Le bénéficiaire est responsable de la protection des informations stockées sur
            le matériel. Il garde ses identifiants et mots de passe secrets, verrouille sa
            session lorsqu'il s'absente et ne diffuse aucune donnée de l'Entreprise, de ses
            clients ou de ses collaborateurs sans autorisation. Il respecte la législation
            en vigueur en Côte d'Ivoire relative à la protection des données à caractère
            personnel.
        </p>
    </div>

    <div class="cgu-article">
        <h4>Article 5 — Entretien et incidents</h4>
        <p>
            Toute panne, anomalie, détérioration ou suspicion de virus doit être signalée
            sans délai au service informatique. Le bénéficiaire s'interdit toute réparation
            ou intervention technique par lui-même ou par un prestataire extérieur non
            mandaté par l'Entreprise.
        </p>
    </div>

    <div class="cgu-article">
        <h4>Article 6 — Perte, vol et dommages</h4>
        <p>
            En cas de perte ou de vol, le bénéficiaire prévient immédiatement son supérieur
            hiérarchique et le service informatique, et fournit dans les meilleurs délais une
            déclaration auprès des autorités compétentes. Il prend toutes les précautions
            raisonnables pour prévenir ces risques (matériel non laissé sans surveillance,
            notamment dans un véhicule ou un lieu public). Sa responsabilité peut être
            engagée en cas de négligence ou d'utilisation non conforme, dans le respect de la
            réglementation du travail applicable.
        </p>
    </div>

    <div class="cgu-article">
        <h4>Article 7 — Contrôle</h4>
        <p>
            L'Entreprise peut, à tout moment et dans le respect de la loi, vérifier l'état,
            la localisation et la bonne utilisation du matériel (inventaire, scan du QR code,
            audit technique). Le bénéficiaire s'engage à présenter le matériel sur demande.
        </p>
    </div>

    <div class="cgu-article">
        <h4>Article 8 — Restitution</h4>
        <p>
            Le matériel, ainsi que ses accessoires, est restitué en bon état, compte tenu de
            l'usure normale, à la première demande de l'Entreprise, lors d'un changement de
            poste ou à la fin du contrat de travail ou de la mission. Les données
            personnelles du bénéficiaire doivent être retirées avant la restitution ; le
            service informatique procède ensuite à la réinitialisation du matériel.
        </p>
    </div>

    <div class="cgu-article">
        <h4>Article 9 — Manquements</h4>
        <p>
            Tout manquement aux présentes conditions peut entraîner le retrait du matériel
            et des mesures disciplinaires prévues par le règlement intérieur et la
            réglementation en vigueur, sans préjudice de toute action visant à réparer le
            préjudice subi par l'Entreprise.
        </p>
    </div>

    <div class="cgu-accept">
        Le bénéficiaire déclare avoir lu et compris les présentes conditions, et accepte de
        s'y conformer pour toute la durée d'utilisation du matériel référencé
        {{ $attribution->equipement->code_inventaire ?? '' }}.
    </div>
<br>
<br><br><br>
<br>
    <!-- SIGNATURES (toujours sur la dernière page) -->
    <table class="signatures">
        <tr>
            <td>
                <div class="signature-box">
                    <div class="signature-hint">REMIS PAR</div>
                    <div class="signature-name">
                        {{ $attribution->attribue_par ?? 'Responsable IT' }}
                    </div>
                    <div class="signature-hint">Nom, date et signature</div>
                </div>
            </td>

            <td>
                <div class="signature-box">
                    <div class="signature-hint">REÇU PAR LE BÉNÉFICIAIRE</div>
                    <div class="signature-name">
                        {{ $attribution->ressource->nom ?? '' }}
                        {{ $attribution->ressource->prenom ?? '' }}
                    </div>
                    <div class="signature-hint">Mention « Lu et approuvé », nom, date et signature</div>
                </div>
            </td>
        </tr>
    </table>

</div>

</body>
</html>