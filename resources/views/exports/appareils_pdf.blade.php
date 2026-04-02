<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Liste des appareils</title>

<style>
@page { margin: 20px; }

body {
    font-family: DejaVu Sans, Arial, sans-serif;
    font-size: 12px;
    color: #000;
}

/* TABLES */
table {
    border-collapse: collapse;
    width: 100%;
}

td, th {
    border: 1px solid #030C5B;
    padding: 6px;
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

.small-text {
    font-size: 11px;
}

.center {
    text-align: center;
}

.bold {
    font-weight: bold;
}

/* SECTION */
.section-title {
    text-align: center;
    font-weight: bold;
    font-size: 15px;
    color: #fff;
    background-color: #030C5B;
    padding: 8px;
    margin-top: 10px;
}

/* LOGO */
.logo {
    width: 100px;
}

/* TABLE LISTE */
.list-table th {
    background-color: #F2DA46;
    text-align: center;
}

.list-table tr:nth-child(even) {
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

@php
    $user = auth()->user();
    $societe = $user->getSociete();
@endphp

@if($user->hasRole('tout') || ($societe?->nom === 'DELCOM GROUP'))
<table class="header-table">
    <tr>
        <td style="width:20%" class="center">
            <img src="{{ public_path('assets/delcom.png') }}" class="logo">
        </td>
        <td class="header-title">
            LISTE DES APPAREILS
        </td>
        <td style="width:20%" class="center">
            <img src="{{ public_path('assets/delcom.png') }}" class="logo">
        </td>
    </tr>
    <tr>
        <td></td>
        <td class="small-text center">
            {{ $societe?->nom ?? '' }}<br>
            {{ $societe?->adresse ?? '' }}<br>
            {{ $societe?->telephone ?? '' }}<br>
            Date : {{ date('d/m/Y') }}
        </td>
        <td></td>
    </tr>
</table>

@elseif($societe?->nom === 'URPHORAN')
<table class="header-table">
    <tr>
        <td style="width:20%" class="center">
            <img src="{{ public_path('assets/ur_phoran.jfif') }}" class="logo">
        </td>
        <td class="header-title">
            LISTE DES APPAREILS
        </td>
        <td style="width:20%" class="center">
            <img src="{{ public_path('assets/ur_phoran.jfif') }}" class="logo">
        </td>
    </tr>
    <tr>
        <td></td>
        <td class="small-text center">
            {{ $societe?->nom ?? '' }}<br>
            {{ $societe?->adresse ?? '' }}<br>
            {{ $societe?->telephone ?? '' }}<br>
            Date : {{ date('d/m/Y') }}
        </td>
        <td></td>
    </tr>
</table>

@else
<table class="header-table">
    <tr>
        <td class="header-title">
            LISTE DES APPAREILS
        </td>
    </tr>
    <tr>
        <td class="small-text center">
            {{ $societe?->nom ?? '' }}<br>
            {{ $societe?->adresse ?? '' }}<br>
            {{ $societe?->telephone ?? '' }}<br>
            Date : {{ date('d/m/Y') }}
        </td>
    </tr>
</table>
@endif

<br>

<!-- SECTION -->
<div class="section-title">LISTE DES ÉQUIPEMENTS</div>

<table class="list-table">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Marque</th>
            <th>Type</th>
            <th>Série</th>
            <th>Société</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @forelse($appareils as $a)
            <tr>
                <td>{{ $a->nom }}</td>
                <td>{{ $a->marque ?? '-' }}</td>
                <td>{{ $a->type ?? '-' }}</td>
                <td>{{ $a->numero_serie ?? '-' }}</td>
                <td>{{ $a->societe->nom ?? '-' }}</td>
                <td class="center">{{ $a->date ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="center">Aucun appareil trouvé</td>
            </tr>
        @endforelse
    </tbody>
</table>

<!-- FOOTER -->
<div class="footer">
    © {{ date('Y') }} Tous droits réservés | Delcom Group
</div>

</body>
</html>