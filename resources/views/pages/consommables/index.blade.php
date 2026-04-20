@extends('layouts.index')

@section('title')
    Gestion des consommables
@endsection

@section('toolbar')
    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
        Accueil
        <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
        <small class="text-muted fs-7 fw-bold my-1 ms-1">Gestion des consommables</small>
    </h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <form id="consFilterForm" class="d-flex align-items-center position-relative my-1 gap-2">
                    <input type="text" id="cons-search" name="search" class="form-control form-control-solid w-250px"
                        placeholder="Rechercher..." value="{{ request('search') }}">
                    <input type="date" id="cons-date-from" name="date_from" class="form-control form-control-solid" value="{{ request('date_from') }}">
                    <input type="date" id="cons-date-to" name="date_to" class="form-control form-control-solid" value="{{ request('date_to') }}">
                    <div class="form-check form-check-sm form-check-custom form-check-solid">
                        <input class="form-check-input" type="checkbox" name="critical" value="1" id="cons-critical"
                            {{ request()->boolean('critical') ? 'checked' : '' }}>
                        <label class="form-check-label" for="cons-critical">Stock critique</label>
                    </div>
                    <button class="btn btn-light-primary" type="button" id="cons-apply-filter">Filtrer</button>
                </form>
            </div>
            <div class="card-toolbar">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddConsommable">
                    Ajouter un consommable
                </button>
            </div>
        </div>
        <div class="card-body pt-0">
            @if(session('success'))
                <div class="alert alert-success mt-4">{{ session('success') }}</div>
            @endif

            <div id="datapart-container">
                @include('pages.consommables.datapart', ['consommables' => $consommables])
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalAddConsommable" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-500px">
            <div class="modal-content">
                <form method="POST" action="{{ route('consommables.store') }}" id="consommableCreateForm">
                    @csrf
                    <div class="modal-header">
                        <h2>Ajouter un consommable</h2>
                        <button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">✕</button>
                    </div>
                    <div class="modal-body py-10 px-lg-17">
                        <div class="mb-5">
                            <label class="required fw-bold mb-2">Nom</label>
                            <input type="text" class="form-control form-control-solid" name="nom" required>
                        </div>
                        <div class="mb-5">
                            <label class="fw-bold mb-2">Unite</label>
                            <input type="text" class="form-control form-control-solid" name="unite">
                        </div>
                        <div class="mb-5">
                            <label class="required fw-bold mb-2">Quantite initiale</label>
                            <input type="number" step="0.01" min="0" class="form-control form-control-solid" name="stock_initial" required>
                        </div>
                        <div class="mb-5">
                            <label class="required fw-bold mb-2">Date d'enregistrement</label>
                            <input type="date" class="form-control form-control-solid" name="date_enregistrement" value="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        <div class="mb-5">
                            <label class="fw-bold mb-2">Seuil d'alerte</label>
                            <input type="number" step="0.01" min="0" class="form-control form-control-solid" name="seuil_alerte" value="0">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditConsommable" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-500px">
            <div class="modal-content">
                <form method="POST" action="" id="consommableEditForm">
                    @csrf
                    <input type="hidden" name="_method" value="PUT">
                    <div class="modal-header">
                        <h2>Modifier consommable</h2>
                        <button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">✕</button>
                    </div>
                    <div class="modal-body py-10 px-lg-17">
                        <div class="mb-5">
                            <label class="required fw-bold mb-2">Nom</label>
                            <input type="text" class="form-control form-control-solid" name="nom" id="edit_nom" required>
                        </div>
                        <div class="mb-5">
                            <label class="fw-bold mb-2">Unite</label>
                            <input type="text" class="form-control form-control-solid" name="unite" id="edit_unite">
                        </div>
                        <div class="mb-5">
                            <label class="required fw-bold mb-2">Date d'enregistrement</label>
                            <input type="date" class="form-control form-control-solid" name="date_enregistrement" id="edit_date_enregistrement" required>
                        </div>
                        <div class="mb-5">
                            <label class="fw-bold mb-2">Seuil d'alerte</label>
                            <input type="number" step="0.01" min="0" class="form-control form-control-solid" name="seuil_alerte" id="edit_seuil_alerte">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Mettre a jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    @include('pages.consommables.scripts')
@endsection

