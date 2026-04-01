<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Fiche de suivi d'équipement</title>
<style>
@page {
    margin: 20px;
}

body {
    font-family: DejaVu Sans, Arial, sans-serif;
    font-size: 12px;
    color: #000;
}

/* TABLES */
table {
    border-collapse: collapse;
    width: 100%;
    table-layout: fixed; /* permet de gérer les largeurs fixes et les retours à la ligne */
}

/* CELLULES */
td, th {
    border: 1px solid #030C5B;
    padding: 7px;
    word-wrap: break-word; /* pour que le texte long aille à la ligne */
    white-space: normal;   /* retour à la ligne normal */
}

/* HEADER */
.header-table td {
    border: none;
}

.header-title {
    text-align: center;
    font-weight: bold;
    font-size: 18px;
    color: #030C5B;
}

/* TEXTES */
.small-text {
    font-size: 11px;
}

.center {
    text-align: center;
}

.bold {
    font-weight: bold;
}

/* TITRES DE SECTION */
.section-title {
    text-align: center;
    font-weight: bold;
    font-size: 15px;
    color: #ffffff;
    background-color: #030C5B;
    padding: 8px;
}

/* LOGO */
.logo {
    width: 120px;
}

/* TABLE INFOS */
.info-table td:first-child {
    width: 40%;
    font-weight: bold;
}

/* TABLE ACTIONS */
.actions-table th {
    background-color: #F2DA46;
    color: #000;
    text-align: center;
}

.actions-table td {
    text-align: left;
}

/* LIGNES ALTERNÉES */
.actions-table tr:nth-child(even) {
    background-color: #f4f4f4;
}

/* FOOTER */
.footer {
    margin-top: 20px;
    text-align: center;
    font-size: 10px;
    color: #555;
    border-top: 1px solid #030C5B;
    padding-top: 5px;
}
</style>
</head>

<body>

<!-- HEADER -->
<table class="header-table">
    <tr>
        <td style="width: 20%;" class="center">
            <img src="{{ public_path('assets/delcom.png') }}" class="logo">
        </td>

        <td class="header-title">
            FICHE DE SUIVI D'ÉQUIPEMENT
        </td>

        <td style="width: 20%;" class="center">
            <img src="{{ public_path('assets/delcom.png') }}" class="logo">
        </td>
    </tr>

    <tr>
        <td></td>
        <td class="small-text center">
            {{ $appareil->societe->nom ?? '-' }}<br>
            Ouèdo, Abomey-Calavi, Bénin<br>
            Contact : (00229) 0194694555 - 0191134880 <br>
            Date : {{ date('d/m/Y') }}
        </td>
        <td></td>
    </tr>
</table>

<br>

<!-- INFORMATIONS -->
<div class="section-title">INFORMATIONS GÉNÉRALES</div>

<table class="info-table">
    <tr>
        <td>Nom</td>
        <td>{{ $appareil->nom }}</td>
    </tr>

    <tr>
        <td>Marque</td>
        <td>{{ $appareil->marque ?? '-' }}</td>
    </tr>

    <tr>
        <td>Type</td>
        <td>{{ $appareil->type ?? '-' }}</td>
    </tr>

    <tr>
        <td>Numéro de série</td>
        <td>{{ $appareil->numero_serie ?? '-' }}</td>
    </tr>

    <tr>
        <td>Date de mise en service</td>
        <td>{{ $appareil->date ?? '-' }}</td>
    </tr>

    <tr>
        <td>Entreprise</td>
        <td>{{ $appareil->societe->nom ?? '-' }}</td>
    </tr>

    <tr>
        <td>Adresse</td>
        <td>{{ $appareil->societe->adresse ?? 'Abomey-Calavi, Bénin' }}</td>
    </tr>
</table>

<br>

<!-- ACTIONS -->
<div class="section-title">
    ACTIONS RÉALISÉES POUR L'APPAREIL {{ $appareil->nom }}
</div>

<table class="actions-table">
    <tr>
        <th style="width: 25%;">Action</th>
        <th style="width: 25%;">Date</th>
        <th style="width: 50%;">Description</th>
    </tr>

    @forelse($appareil->actions as $action)
        <tr>
            <td>{{ $action->categorie }}</td>
            <td class="center">{{ $action->date_action ?? '-' }}</td>
            <td>{{ $action->description ?? '-' }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="3" class="center">Aucune action enregistrée</td>
        </tr>
    @endforelse
</table>

<!-- FOOTER -->
<div class="footer">
    © {{ date('Y') }} Tous droits réservés | Delcom Group
</div>

</body>
</html>