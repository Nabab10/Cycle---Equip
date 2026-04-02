<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Fiche de suivi d'équipement</title>

<style>
@page { margin: 20px; }

body {
    font-family: DejaVu Sans, Arial, sans-serif;
    font-size: 12px;
}

/* TABLE */
table {
    border-collapse: collapse;
    width: 100%;
}

td, th {
    border: 1px solid #030C5B;
    padding: 6px;
    word-wrap: break-word;
    vertical-align: top;
}

/* TITRES */

/* HEADER */
.header-title {
    text-align: center;
    font-weight: bold;
    font-size: 18px;
    color: #030C5B;
}

.center { text-align: center; }
.bold { font-weight: bold; }

.logo { width: 100px; }

/* PHOTOS */
.section-title {
    text-align: center;
    font-weight: bold;
    font-size: 14px;
    color: #fff;
    background-color: #030C5B;
    padding: 6px;
    margin-top: 20px;   /* espace au-dessus du titre */
    margin-bottom: 10px; /* espace en dessous du titre */
}

.photo-row-table {
    width: 100%;
    border-spacing: 5px; /* espace entre les images */
    margin-top: 10px;    /* espace au-dessus des images */
    margin-bottom: 20px; /* espace après les images */
}

.photo-row-table td {
    width: 50%;           /* 2 images par ligne */
    vertical-align: top;
}

.photo-row-table img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    display: block;
    border: 1px solid #ccc;
}

/* TABLE HEADER HISTORIQUE */
table th {
    background-color: #f2f2f2;
    text-align: center;
}

/* TABLE BODY HISTORIQUE */
table td {
    font-size: 11px;
}

/* PETIT ESPACE ENTRE LES TABLEAUX */
table + table {
    margin-top: 15px;
}
</style>

</head>

<body>

<!-- HEADER -->
@if($appareil->societe->nom === 'DELCOM GROUP')
<table>
<tr>
    <td class="center" style="width:20%">
        <img src="{{ public_path('assets/delcom.png') }}" class="logo">
    </td>
    <td class="header-title">
        FICHE DE SUIVI D'ÉQUIPEMENT
    </td>
    <td class="center" style="width:20%">
        <img src="{{ public_path('assets/delcom.png') }}" class="logo">
    </td>
</tr>
<tr>
<td colspan="3" class="center">
    {{ $appareil->societe->nom }} <br>
    {{ $appareil->societe->adresse }} <br>
    {{ $appareil->societe->telephone }} <br>
    Date : {{ date('d/m/Y') }}
</td>
</tr>
</table>
@elseif($appareil->societe->nom === 'URPHORAN')
<table>
<tr>
    <td class="center" style="width:20%">
        <img src="{{ public_path('assets/ur_phoran.jfif') }}" class="logo">
    </td>
    <td class="header-title">
        FICHE DE SUIVI D'ÉQUIPEMENT
    </td>
    <td class="center" style="width:20%">
        <img src="{{ public_path('assets/ur_phoran.jfif') }}" class="logo">
    </td>
</tr>
<tr>
<td colspan="3" class="center">
    {{ $appareil->societe->nom }} <br>
    {{ $appareil->societe->adresse }} <br>
    {{ $appareil->societe->telephone }} <br>
    Date : {{ date('d/m/Y') }}
</td>
</tr>
</table>
@else
<table>
<tr>
    <td colspan="3" class="header-title center" style="padding:10px;">
        FICHE DE SUIVI D'ÉQUIPEMENT
    </td>
</tr>
<tr>
<td colspan="3" class="center">
    {{ $appareil->societe->nom }} <br>
    {{ $appareil->societe->adresse }} <br>
    {{ $appareil->societe->telephone }} <br>
    Date : {{ date('d/m/Y') }}
</td>
</tr>
</table>
@endif

<!-- 1 IDENTIFICATION -->
<div class="section-title">1. IDENTIFICATION DE L’ÉQUIPEMENT</div>
<table>
<tr><td class="bold">Nom</td><td>{{ $appareil->nom }}</td></tr>
<tr><td class="bold">Code équipement</td><td>{{ $appareil->code_equipement ?? '-' }}</td></tr>
<tr><td class="bold">Désignation</td><td>{{ $appareil->designation ?? '-' }}</td></tr>
<tr><td class="bold">Marque / Modèle</td><td>{{ $appareil->marque ?? '-' }}</td></tr>
<tr><td class="bold">Numéro de série</td><td>{{ $appareil->numero_serie ?? '-' }}</td></tr>
<tr><td class="bold">Type d’équipement</td><td>{{ $appareil->type ?? '-' }}</td></tr>
<tr><td class="bold">Domaine de mesure</td><td>{{ $appareil->domaine_mesure ?? '-' }}</td></tr>
<tr><td class="bold">Plage de mesure</td><td>{{ $appareil->plage_mesure ?? '-' }}</td></tr>
</table>

<!-- 2 DONNEES INITIALES -->
<div class="section-title">2. DONNÉES INITIALES</div>
<table>
<tr><td class="bold">Fournisseur</td><td>{{ $appareil->fournisseur ?? '-' }}</td></tr>
<tr><td class="bold">Bon de commande / Facture n°</td><td>{{ $appareil->bon_commande ?? '-' }}</td></tr>
<tr><td class="bold">Date de réception</td><td>{{ $appareil->date_reception ?? '-' }}</td></tr>
<tr><td class="bold">Date de mise en service</td><td>{{ $appareil->date_mise_service ?? '-' }}</td></tr>
<tr><td class="bold">Laboratoire de calibration</td><td>{{ $appareil->laboratoire ?? '-' }}</td></tr>
<tr><td class="bold">N° certificat</td><td>{{ $appareil->certificat_numero ?? '-' }}</td></tr>
<tr><td class="bold">Date du certificat</td><td>{{ $appareil->date_certificat ?? '-' }}</td></tr>
<tr><td class="bold">Périodicité (mois)</td><td>{{ $appareil->periodicite ?? '-' }}</td></tr>
</table>

<!-- 3 PHOTOS -->
<div class="section-title">3. PHOTOS</div>

@if(!empty($appareil->photos))
    <table class="photo-row-table">
        <tr>
            @foreach($appareil->photos as $index => $photo)
                <td>
                    <img src="{{ public_path('storage/' . $photo) }}" alt="Photo équipement">
                </td>
                @if(($index + 1) % 2 == 0)
                    </tr><tr>
                @endif
            @endforeach
            {{-- Si le nombre d'images est impair, fermer la dernière cellule --}}
            @if(count($appareil->photos) % 2 != 0)
                <td></td>
            @endif
        </tr>
    </table>
@else
    <p>Aucune photo disponible</p>
@endif

<!-- 4 HISTORIQUE -->
<div class="section-title">4. HISTORIQUE DES INTERVENTIONS / ÉVÉNEMENTS</div>
<table>
<tr>
    <th>N°</th>
    <th>Date</th>
    <th>Type d’intervention</th>
    <th>DDescription / objet</th>
    <th>Intervenant(interne / externe)</th>
    <th>Résultat / constat</th>
    <th>Décision / Statut</th>
    <th>Pièces</th>
</tr>
@forelse($appareil->actions as $index => $action)
<tr>
    <td class="center">{{ $index + 1 }}</td>
    <td>{{ $action->date_action ?? '-' }}</td>
    <td>{{ $action->categorie ?? '-' }}</td>
    <td>{{ $action->description ?? '-' }}</td>
    <td>{{ $action->intervenant ?? '-' }}</td>
    <td>{{ $action->resultat ?? '-' }}</td>
    <td>{{ $action->decision ?? '-' }}</td>
    <td>{{ $action->piece ?? '-' }}</td>
</tr>
@empty
<tr>
    <td colspan="8" class="center">Aucune intervention</td>
</tr>
@endforelse
</table>

</body>
</html>