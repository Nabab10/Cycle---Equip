<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Fiche de suivi d'equipement</title>

<style>
@page { margin: 20px; }

body {
    font-family: DejaVu Sans, Arial, sans-serif;
    font-size: 12px;
}

table {
    border-collapse: collapse;
    width: 100%;
}

td, th {
    border: 1px solid #000;
    padding: 6px;
    word-wrap: break-word;
    vertical-align: top;
}

.header-title {
    text-align: center;
    font-weight: bold;
    font-size: 18px;
    color: #000;
}

.center { text-align: center; }
.bold { font-weight: bold; }
.logo { width: 100px; }

.section-title {
    text-align: center;
    font-weight: bold;
    font-size: 14px;
    color: #fff;
    background-color: #000;
    padding: 6px;
    margin-top: 20px;
    margin-bottom: 10px;
}

.photo-row-table {
    width: 100%;
    border-spacing: 5px;
    margin-top: 10px;
    margin-bottom: 20px;
}

.photo-row-table td {
    width: 50%;
    vertical-align: top;
}

.photo-row-table img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    display: block;
    border: 1px solid #ccc;
}

table th {
    background-color: #f2f2f2;
    text-align: center;
}

table td {
    font-size: 11px;
}

table + table {
    margin-top: 15px;
}
</style>
</head>

<body>
@php
    $resolveLocalAssetPath = function (?string $path): ?string {
        if (empty($path)) {
            return null;
        }

        $normalizedPath = ltrim($path, '/\\');
        $candidatePaths = [
            storage_path('app/public/' . $normalizedPath),
            public_path($normalizedPath),
            public_path('storage/' . $normalizedPath),
        ];

        foreach ($candidatePaths as $candidatePath) {
            if (file_exists($candidatePath)) {
                return $candidatePath;
            }
        }

        return null;
    };

    $logoPath = $resolveLocalAssetPath($appareil->societe?->logo);
    $hasLogo = $logoPath && file_exists($logoPath);
    $photoPaths = collect(is_array($appareil->photos) ? $appareil->photos : [])
        ->map(fn ($photo) => $resolveLocalAssetPath($photo))
        ->filter()
        ->values();
@endphp

<table>
<tr>
    <td class="center" style="width:20%">
        @if($hasLogo)
            <img src="{{ $logoPath }}" class="logo" alt="Logo">
        @endif
    </td>
    <td class="header-title center" style="padding:10px;">
        FICHE DE SUIVI D'EQUIPEMENT
    </td>
    <td class="center" style="width:20%">
        @if($hasLogo)
            <img src="{{ $logoPath }}" class="logo" alt="Logo">
        @endif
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

<div class="section-title">1. IDENTIFICATION DE L'EQUIPEMENT</div>
<table>
<tr><td class="bold">Nom</td><td>{{ $appareil->nom }}</td></tr>
<tr><td class="bold">Code equipement</td><td>{{ $appareil->code_equipement ?? '-' }}</td></tr>
<tr><td class="bold">Designation</td><td>{{ $appareil->designation ?? '-' }}</td></tr>
<tr><td class="bold">Marque / Modele</td><td>{{ $appareil->marque ?? '-' }}</td></tr>
<tr><td class="bold">Numero de serie</td><td>{{ $appareil->numero_serie ?? '-' }}</td></tr>
<tr><td class="bold">Type d'equipement</td><td>{{ $appareil->type ?? '-' }}</td></tr>
<tr><td class="bold">Domaine de mesure</td><td>{{ $appareil->domaine_mesure ?? '-' }}</td></tr>
<tr><td class="bold">Plage de mesure</td><td>{{ $appareil->plage_mesure ?? '-' }}</td></tr>
</table>

<div class="section-title">2. DONNEES INITIALES</div>
<table>
<tr><td class="bold">Fournisseur</td><td>{{ $appareil->fournisseur ?? '-' }}</td></tr>
<tr><td class="bold">Bon de commande / Facture no</td><td>{{ $appareil->bon_commande ?? '-' }}</td></tr>
<tr><td class="bold">Date de reception</td><td>{{ $appareil->date_reception ?? '-' }}</td></tr>
<tr><td class="bold">Date de mise en service</td><td>{{ $appareil->date_mise_service ?? '-' }}</td></tr>
<tr><td class="bold">Laboratoire de calibration</td><td>{{ $appareil->laboratoire ?? '-' }}</td></tr>
<tr><td class="bold">No certificat</td><td>{{ $appareil->certificat_numero ?? '-' }}</td></tr>
<tr><td class="bold">Date du certificat</td><td>{{ $appareil->date_certificat ?? '-' }}</td></tr>
<tr><td class="bold">Periodicite (mois)</td><td>{{ $appareil->periodicite ?? '-' }}</td></tr>
</table>

<div class="section-title">3. PHOTOS</div>

@if($photoPaths->isNotEmpty())
    <table class="photo-row-table">
        <tr>
            @foreach($photoPaths as $index => $photoPath)
                <td>
                    <img src="{{ $photoPath }}" alt="Photo">
                </td>
                @if(($index + 1) % 2 == 0)
                    </tr><tr>
                @endif
            @endforeach
            @if($photoPaths->count() % 2 != 0)
                <td></td>
            @endif
        </tr>
    </table>
@else
    <p>Photo non renseignee</p>
@endif

<div class="section-title">4. HISTORIQUE DES INTERVENTIONS / EVENEMENTS</div>
<table>
<tr>
    <th>No</th>
    <th>Date de l'action</th>
    <th>Action</th>
    <th>Description</th>
</tr>
@forelse($appareil->actions as $index => $action)
<tr>
    <td class="center">{{ $index + 1 }}</td>
    <td>{{ $action->date_action ?? '-' }}</td>
    <td>{{ $action->categorie ?? '-' }}</td>
    <td>{{ $action->description ?? '-' }}</td>
</tr>
@empty
<tr>
    <td colspan="4" class="center">Aucune action</td>
</tr>
@endforelse
</table>
</body>
</html>
