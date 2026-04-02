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
                <div class="p-4 bg-light rounded h-100 d-flex flex-column" style="line-height:1.8;">

    <div class="fw-bold fs-4 mb-4">Informations Générales</div>

    @php
        function formatDate($date) {
            return $date ? \Carbon\Carbon::parse($date)->format('d/m/Y') : '-';
        }
    @endphp

    <div class="mb-3">
        <strong>Nom :</strong>
        <span class="badge badge-light-info fw-bold ms-1">{{ $appareil->nom ?? '-' }}</span>
    </div>

    <div class="mb-3">
        <strong>Marque / Modèle :</strong>
        <span class="ms-1">{{ $appareil->marque ?? '-' }}</span>
    </div>

    <div class="mb-3">
        <strong>Type d'équipement :</strong>
        <span class="ms-1">{{ $appareil->type ?? '-' }}</span>
    </div>

    <div class="mb-3">
        <strong>Numéro de série :</strong>
        <span class="ms-1">{{ $appareil->numero_serie ?? '-' }}</span>
    </div>

    <div class="mb-3">
        <strong>Code équipement :</strong>
        <span class="ms-1">{{ $appareil->code_equipement ?? '-' }}</span>
    </div>

    <div class="mb-3">
        <strong>Désignation :</strong>
        <span class="ms-1">{{ $appareil->designation ?? '-' }}</span>
    </div>

    <div class="mb-3">
        <strong>Domaine de mesure :</strong>
        <span class="ms-1">{{ $appareil->domaine_mesure ?? '-' }}</span>
    </div>

    <div class="mb-3">
        <strong>Plage de mesure :</strong>
        <span class="ms-1">{{ $appareil->plage_mesure ?? '-' }}</span>
    </div>

    <div class="mb-3">
        <strong>Fournisseur :</strong>
        <span class="ms-1">{{ $appareil->fournisseur ?? '-' }}</span>
    </div>

    <div class="mb-3">
        <strong>Bon de commande / Facture :</strong>
        <span class="ms-1">{{ $appareil->bon_commande ?? '-' }}</span>
    </div>

    <div class="mb-3">
        <strong>Laboratoire :</strong>
        <span class="ms-1">{{ $appareil->laboratoire ?? '-' }}</span>
    </div>

    <div class="mb-3">
        <strong>N° certificat :</strong>
        <span class="ms-1">{{ $appareil->certificat_numero ?? '-' }}</span>
    </div>

    <div class="mb-3">
        <strong>Date certificat :</strong>
        <span class="ms-1">{{ formatDate($appareil->date_certificat) }}</span>
    </div>

    <div class="mb-3">
        <strong>Périodicité (mois) :</strong>
        <span class="ms-1">{{ $appareil->periodicite ?? '-' }}</span>
    </div>

    <div class="mb-3">
        <strong>Date réception :</strong>
        <span class="ms-1">{{ formatDate($appareil->date_reception) }}</span>
    </div>

    <div class="mb-3">
        <strong>Date mise en service :</strong>
        <span class="ms-1">{{ formatDate($appareil->date_mise_service) }}</span>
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
                    <div class="mt-3">
            <div class="mt-4">
    <div class="fw-bold fs-5 mb-3">Photos</div>

    @if(!empty($appareil->photos) && is_array($appareil->photos))
        <div id="appareilCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach($appareil->photos as $index => $photo)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        <img src="{{ asset('storage/' . $photo) }}" 
                             class="d-block w-100 rounded border" 
                             alt="Photo appareil"
                             style="height:460px; object-fit:cover;">
                    </div>
                @endforeach
            </div>

            @if(count($appareil->photos) > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#appareilCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Précédent</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#appareilCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Suivant</span>
                </button>
            @endif

            @if(count($appareil->photos) > 1)
                <div class="carousel-indicators mt-2">
                    @foreach($appareil->photos as $index => $photo)
                        <button type="button" data-bs-target="#appareilCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}" aria-label="Photo {{ $index + 1 }}"></button>
                    @endforeach
                </div>
            @endif
        </div>
    @else
        <div class="text-muted">Aucune photo disponible</div>
    @endif
</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tableau des actions -->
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
                    <th>Intervenant</th>
                    <th>Résultat / Constat</th>
                    <th>Décision / Statut</th>
                    <th>Pièces</th>
                    <th>Date de l'action</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appareil->actions as $action)
                    <tr>
                        <td style="max-width:150px; word-wrap: break-word; white-space: normal;">
                            {{ $action->categorie ?? '-' }}
                        </td>
                        <td style="max-width:120px; word-wrap: break-word; white-space: normal;">
                            {{ $action->intervenant ?? '-' }}
                        </td>
                        <td style="max-width:150px; word-wrap: break-word; white-space: normal;">
                            {{ $action->resultat ?? '-' }}
                        </td>
                        <td style="max-width:150px; word-wrap: break-word; white-space: normal;">
                            {{ $action->decision ?? '-' }}
                        </td>
                        <td style="max-width:150px; word-wrap: break-word; white-space: normal;">
                            {{ $action->piece ?? '-' }}
                        </td>
                        <td style="max-width:120px; word-wrap: break-word; white-space: normal;">
                            {{ $action->date_action ? \Carbon\Carbon::parse($action->date_action)->format('d/m/Y') : '-' }}
                        </td>
                        <td style="max-width:300px; word-wrap: break-word; white-space: normal;">
                            {{ $action->description ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Aucune action enregistrée</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection