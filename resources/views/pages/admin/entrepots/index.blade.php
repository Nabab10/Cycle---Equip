@extends('layouts.index')

@section('title')
    Gestion des entrepots
@endsection

@section('toolbar')
    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
        Administration
        <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
        <small class="text-muted fs-7 fw-bold my-1 ms-1">Gestion des entrepôts</small>
    </h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <div class="d-flex align-items-center position-relative my-1">
                    <span class="svg-icon svg-icon-1 position-absolute ms-6"></span>
                    <input type="text" id="searchInput" class="form-control form-control-solid w-250px ps-14"
                        placeholder="Rechercher...">
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#entrepotCreateModal">
                    <span class="svg-icon svg-icon-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1"
                                transform="rotate(-90 11.364 20.364)" fill="black"></rect>
                            <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black"></rect>
                        </svg>
                    </span>
                    Ajouter un entrepôt
                </button>
            </div>
        </div>
        <div class="card-body pt-0">
            <div id="datapart-container">
                @include('pages.admin.entrepots.datapart', ['entrepots' => $entrepots, 'societes' => $societes])
            </div>
        </div>
    </div>

    @include('pages.admin.entrepots.modal-create')
    @include('pages.admin.entrepots.modal-edit')
    @include('pages.admin.entrepots.modal-archive')
    @include('pages.admin.entrepots.modal-restore')
@endsection

@section('scripts')
    @include('pages.admin.entrepots.scripts')
@endsection
