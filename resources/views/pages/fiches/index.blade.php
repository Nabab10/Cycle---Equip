@extends('layouts.index')

@section('title')
    Gestion du cycle de vie des appareils - Plateforme interne
@endsection

@section('toolbar')
<div class="d-flex justify-content-between align-items-center flex-wrap">
    <!-- Bouton Retour -->
    <a href="{{ route('appareils.index') }}" class="btn btn-primary btn-sm me-3 mb-2">
        <i class="bi bi-arrow-left me-1"></i> Retour
    </a>

    <!-- Titre de la page -->
    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1 flex-grow-1 flex-wrap">
        Fiche technique
        <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
        <small class="text-muted fs-7 fw-bold my-1 ms-1 text-truncate" style="max-width:300px;">{{ $appareil->nom }}</small>
    </h1>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-header border-0 pt-6 d-flex flex-wrap justify-content-between align-items-center">
        <div class="card-title mb-2">
            <div class="d-flex flex-column">
                <span class="fw-bold fs-4 text-truncate" style="max-width:400px;">{{ $appareil->nom }}</span>
            </div>
        </div>
        <a href="{{ route('fiche.download', $appareil->id) }}"
           class="btn btn-danger d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-download"></i>
            Télécharger la fiche
        </a>
    </div>

    <div class="card-body">
        <div class="row g-6">
            <div class="col-md-6">
                <div class="p-4 bg-light rounded h-100 d-flex flex-column justify-content-start">
                    <div class="fw-bold mb-2">Informations Générales</div>
                    <div class="text-gray-700 mb-2 text-truncate">
                        Nom : 
                        <span class="badge badge-light-info fw-bold text-truncate d-inline-block" style="max-width:100%;">{{ $appareil->nom }}</span>
                    </div>
                    <div class="text-gray-700 text-truncate">
                        Marque : 
                        <span class="badge text-truncate d-inline-block" style="max-width:100%;">{{ $appareil->marque ?? '-' }}</span>
                    </div>
                    <div class="text-gray-700 mt-2 text-truncate">
                        Type : <span class="fw-semibold">{{ $appareil->type ?? '-' }}</span>
                    </div>
                    <div class="text-gray-700 mt-2 text-truncate">
                        Numéro de série : <span class="fw-semibold">{{ $appareil->numero_serie ?? '-' }}</span>
                    </div>
                    <div class="text-gray-700 mt-2 text-truncate">
                        Date de mise en service : <span class="fw-semibold">{{ $appareil->date ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="p-4 bg-light rounded h-100 d-flex flex-column justify-content-start">
                    <div class="fw-bold mb-2">Entreprise</div>
                    <div class="text-gray-700 text-truncate">{{ $appareil->societe->nom ?? '-' }}</div>
                    <div class="text-gray-700 mt-2 text-truncate">
                        Adresse : 
                        <span class="badge badge-light-info fw-semibold text-truncate d-inline-block" style="max-width:100%;">
                            {{ $appareil->societe->adresse ?? 'Abomey-Calavi, Bénin' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tableau des actions -->
<div class="card mt-6">
    <div class="card-header border-0 pt-6">
        <div class="card-title">
            <h3 class="fw-bold">Actions réalisées</h3>
        </div>
    </div>
    <div class="card-body table-responsive">
        <table class="table align-middle table-row-dashed fs-6 gy-5 text-center">
            <thead>
                <tr>
                    <th>Action</th>
                    <th>Date de l'action</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appareil->actions as $action)
                    <tr>
    <td style="max-width:150px; word-wrap: break-word; white-space: normal;">{{ $action->categorie }}</td>
    <td style="max-width:120px; word-wrap: break-word; white-space: normal;">{{ $action->date_action ?? '-' }}</td>
    <td style="max-width:300px; word-wrap: break-word; white-space: normal;">{{ $action->description ?? '-' }}</td>
</tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Aucune action enregistrée</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection