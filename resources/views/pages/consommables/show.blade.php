@extends('layouts.index')

@section('title')
    Detail consommable - {{ $consommable->nom }}
@endsection

@section('toolbar')
    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
        Accueil
        <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
        <small class="text-muted fs-7 fw-bold my-1 ms-1">Detail consommable</small>
    </h1>
@endsection

@section('content')
    <div class="card mb-7">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h3 class="mb-2">{{ $consommable->nom }}</h3>
                <div class="text-muted">
                    Stock actuel: <strong>{{ number_format((float) $consommable->stock_actuel, 2, ',', ' ') }}</strong>
                    {{ $consommable->unite }}
                </div>
            </div>
            <a href="{{ route('consommables.index') }}" class="btn btn-light">Retour</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    @can('consommables.movements.manage')
        <div class="card mb-7">
            <div class="card-header border-0 pt-6">
                <h3 class="card-title">Nouveau mouvement</h3>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddMovement">
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="black"></rect>
                                <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black"></rect>
                            </svg>
                        </span>
                        Ajouter un mouvement
                    </button>
                </div>
            </div>
        </div>
    @endcan

    <div class="card">
        <div class="card-header border-0 pt-6">
            <h3 class="card-title">Historique des mouvements</h3>
            <div class="card-toolbar gap-2">
                @can('consommables.export')
                    <a href="{{ route('consommables.export.excel', $consommable) }}?{{ http_build_query(request()->only(['type', 'date_from', 'date_to'])) }}"
                        class="btn btn-light-success btn-sm">Export Excel</a>
                    <a href="{{ route('consommables.export.pdf', $consommable) }}?{{ http_build_query(request()->only(['type', 'date_from', 'date_to'])) }}"
                        class="btn btn-light-danger btn-sm">Export PDF</a>
                @endcan
            </div>
        </div>
        <div class="card-body pt-0">
            <form method="GET" class="row g-3 mb-5 mt-3">
                <div class="col-md-3">
                    <select name="type" class="form-select form-select-solid" data-control="select2"
                        data-placeholder="Tous les types" data-hide-search="true">

                        <option value=""></option>

                        <option value="entree" {{ request('type') === 'entree' ? 'selected' : '' }}>
                            Entrée
                        </option>

                        <option value="sortie" {{ request('type') === 'sortie' ? 'selected' : '' }}>
                            Sortie
                        </option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="date" name="date_from" class="form-control form-control-solid"
                        value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <input type="date" name="date_to" class="form-control form-control-solid"
                        value="{{ request('date_to') }}">
                </div>
                <div class="col-md-3">
                    <button class="btn btn-light-primary">Filtrer</button>
                </div>
            </form>
            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-5">
                    <thead>
                        <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                            <th>Date</th>
                            <th>Type</th>
                            <th>Quantite</th>
                            <th>Motif</th>
                            <th>Utilisateur</th>
                        </tr>
                    </thead>
                    <tbody class="fw-semibold text-gray-600">
                        @forelse($mouvements as $mouvement)
                            <tr>
                                <td>{{ optional($mouvement->date_mouvement)->format('d/m/Y') }}</td>
                                <td>
                                    @if($mouvement->type === 'entree')
                                        <span class="badge badge-light-success">Entree</span>
                                    @else
                                        <span class="badge badge-light-danger">Sortie</span>
                                    @endif
                                </td>
                                <td>{{ number_format((float) $mouvement->quantite, 2, ',', ' ') }}</td>
                                <td>{{ $mouvement->motif ?: '-' }}</td>
                                <td>{{ $mouvement->user?->nom }} {{ $mouvement->user?->prenom }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Aucun mouvement.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-5">
                {{ $mouvements->links('components.pagination') }}
            </div>
        </div>
    </div>

    @can('consommables.movements.manage')
        @include('pages.consommables.modal.movement')
    @endcan
@endsection