@extends('layouts.index')

@section('title')
    Gestion du cycle de vie des appareils - Plateforme interne
@endsection

@section('toolbar')
    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
        Adminisatration
        <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
        <small class="text-muted fs-7 fw-bold my-1 ms-1">Liste des sociétés</small>
    </h1>
@endsection

@section('content')
<div class="post d-flex flex-column-fluid" id="kt_post">
    <div id="kt_content_container" class="container-xxl">
        <div class="card">

            <!-- HEADER : TOUJOURS VISIBLE -->
            <div class="card-header border-0 pt-6 d-flex flex-wrap align-items-center justify-content-between gap-3">
                
                <!-- SEARCH -->
                <div class="card-title">
                    <form method="GET" id="searchForm">
                        <div class="d-flex align-items-center position-relative">
                            <span class="position-absolute ms-3">
                                <i class="ki-outline ki-magnifier fs-3"></i>
                            </span>
                            <input type="text" id="searchInput" name="search"
                                class="form-control form-control-solid ps-5 w-250px"
                                placeholder="Rechercher...">
                        </div>
                    </form>
                </div>

                <!-- ACTIONS -->
                <div class="d-flex align-items-center gap-3">
                   
                        <button type="button" class="btn btn-success"
                            data-bs-toggle="modal" data-bs-target="#kt_modal_new_societe">
                            <i class="bi bi-plus-circle me-1"></i> Ajouter une société
                        </button>
                </div>

                <!-- BODY : TABLE OU MESSAGE "Aucun appareil" -->
            <div class="card-body py-4">
                
                    <!-- TABLE -->
                    <div id="kt_table_users_wrapper" class="dt-container dt-bootstrap5 dt-empty-footer">
                        <div id="datapart-container">
                            @include('pages.admin.datapart')
                        </div>
                    </div>
                
            </div>

            </div>

        </div>
    </div>
</div>

<!-- MODAL ADD DEVICE -->
@include('pages.admin.modalsociete')

@endsection


