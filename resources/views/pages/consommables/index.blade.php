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
    @php
        $canAddConsommable = auth()->user()?->can('consommables.add');
        $canManageConsommable = auth()->user()?->can('consommables.manage');
    @endphp
    <div class="card">
        <div class="card-header border-0 pt-6 d-flex flex-wrap align-items-center justify-content-between">
            <div class="card-title w-100 w-lg-auto">
                <form id="consFilterForm" class="d-flex align-items-center flex-wrap flex-lg-nowrap gap-2 my-1">
                    <input type="text" id="cons-search" name="search" class="form-control form-control-solid w-250px"
                        placeholder="Rechercher..." value="{{ request('search') }}">

                    <input type="date" id="cons-date-from" name="date_from" class="form-control form-control-solid"
                        value="{{ request('date_from') }}">

                    <input type="date" id="cons-date-to" name="date_to" class="form-control form-control-solid"
                        value="{{ request('date_to') }}">
                    <div class="md-6">
                            <select name="entrepot" class="form-select form-select-solid" data-control="select2"
                                data-placeholder="Entrepôt" data-allow-clear="false"
                                data-hide-search="false">
                                <option value=""></option>
                                <option value="all" {{ request('entrepot') === 'all' ? 'selected' : '' }}>
                                    Tout
                                </option>
                                @foreach($entrepots as $entrepot)
                                    <option value="{{ $entrepot->nom }}" data-societe-id="{{ $entrepot->societe_id }}" {{ request('entrepot') === $entrepot->nom ? 'selected' : '' }}>
                                        {{ $entrepot->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    {{-- <div class="form-check form-check-sm form-check-custom form-check-solid">
                        <input class="form-check-input" type="checkbox" name="critical" value="1" id="cons-critical" {{
                            request()->boolean('critical') ? 'checked' : '' }}>
                        <label class="form-check-label" for="cons-critical">Stock critique</label>
                    </div> --}}

                    <button class="btn btn-light-primary" type="button" id="cons-apply-filter">Filtrer</button>
                </form>
            </div>

            <div class="card-toolbar">
                @if($canAddConsommable)
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddConsommable">
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1"
                                    transform="rotate(-90 11.364 20.364)" fill="black"></rect>
                                <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black"></rect>
                            </svg>
                        </span>
                        Ajouter consommable
                    </button>
                @endif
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

    @if($canAddConsommable)
        @include('pages.consommables.add')
    @endif

    @if($canManageConsommable)
        @include('pages.consommables.edit')
    @endif
@endsection

@section('scripts')
    @include('pages.consommables.scripts')
@endsection