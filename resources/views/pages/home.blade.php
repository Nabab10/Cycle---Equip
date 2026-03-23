@extends('layouts.index')

@section('title')
    Gestion du cycle de vie des appareils - Plateforme interne
@endsection

@section('toolbar')
    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
        Accueil
        <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
        <small class="text-muted fs-7 fw-bold my-1 ms-1">Liste des appareils</small>
    </h1>
@endsection

@section('content')
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card">
                <!-- HEADER -->
                <div class="card-header border-0 pt-6 d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <!-- SEARCH -->
                    <div class="card-title">
                        <form method="GET" id="searchForm">
                            <div class="d-flex align-items-center position-relative">
                                <span class="position-absolute ms-3">
                                    <i class="ki-outline ki-magnifier fs-3"></i>
                                </span>
                                <input type="text" id="searchInput" name="search"
                                    class="form-control form-control-solid ps-5 w-250px" placeholder="Rechercher...">
                            </div>
                        </form>
                    </div>

                    <!-- ACTIONS -->
                    <div class="d-flex align-items-center gap-3">
                        <!-- FILTER -->
                        <button type="button" class="btn btn-light-primary" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <i class="bi bi-funnel me-1"></i> Filtrer
                        </button>
                        <div class="menu menu-sub menu-sub-dropdown w-300px" data-kt-menu="true">
                            <form method="GET" action="#" class="px-7 py-5">

                                <input type="hidden" name="search" value="#">

                                <div class="mb-5">
                                    <label class="form-label fw-semibold">Rôle :</label>
                                    <select name="role" class="form-select form-select-solid">
                                        <option value="">Tous</option>
                                        <option value="technicien">Technicien</option>
                                        <option value="chercheur">Chercheur</option>
                                        <option value="fermier">Fermier</option>
                                        <option value="admin">Administrateur</option>
                                    </select>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <a href="#" class="btn btn-light me-3" data-kt-menu-dismiss="true">
                                        Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        Appliquer
                                    </button>
                                </div>

                            </form>
                        </div>

                        <!-- EXPORT -->
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#export_liste">
                            <i class="bi bi-download fs-2 me-2"></i> Exporter
                        </button>

                    </div>
                </div>

                <!-- BODY -->
                <div class="card-body py-4">
                    <div id="kt_table_users_wrapper" class="dt-container dt-bootstrap5 dt-empty-footer">

                        <!-- TABLE -->
                        <div id="datapart-container" class="table-responsive">
                            {{-- Contenu dynamique --}}
                        </div>

                        <!-- PAGINATION -->
                        <div id="pagination-container" class="row mt-5">
                            <div class="col-sm-12 col-md-5"></div>
                            <div class="col-sm-12 col-md-7 d-flex justify-content-end">
                                {{-- {{ $fermes->links('pagination.custom') }} --}}
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- MODAL EXPORT -->

    <div class="modal fade" id="export_liste" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
        data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered mw-500px">
            <div class="modal-content">

                <div class="modal-header">
                    <h2 class="fw-bold">Exporter la liste des appareils</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>

                <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                    <form id="kt_modal_export_users_form" action="#" method="POST">
                        @csrf

                        <div class="fv-row mb-10">
                            <label class="required fs-6 fw-semibold form-label mb-2">
                                Sélectionner le format d'exportation
                            </label>
                            <select name="format" class="form-select form-select-solid fw-bold" required>
                                <option value="">Sélectionner un format</option>
                                <option value="excel">Excel</option>
                                <option value="pdf">PDF</option>
                            </select>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">
                                Exporter
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>


@endsection