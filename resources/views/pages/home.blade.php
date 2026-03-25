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

            @if(isset($appareils) && $appareils->count() > 0)

                <!-- HEADER (UNIQUEMENT SI DONNÉES) -->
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
                        @if(!auth()->user()->hasRole('tout'))
                            <button type="button" class="btn btn-success"
                                data-bs-toggle="modal" data-bs-target="#kt_modal_new_address">
                                <i class="bi bi-plus-circle me-1"></i> Ajouter un appareil
                            </button>
                        @endif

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

                    <!-- TABLE -->
                    <div id="kt_table_users_wrapper" class="dt-container dt-bootstrap5 dt-empty-footer">
                        <div id="datapart-container" class="table-responsive">
                            @include('pages.datapart')
                        </div>
                    </div>

                </div>

            @else

                <!-- EMPTY STATE (SANS HEADER) -->
                <div class="card-body pb-0">
                    <div class="card-px text-center pt-20 pb-5">

                        <h2 class="fs-2x fw-bolder mb-0">
                            Ajouter un appareil
                        </h2>

                        <p class="text-gray-400 fs-4 fw-bold py-7">
                            Aucun appareil disponible pour l'entreprise
                            <br />Cliquez pour ajouter
                        </p>

                        <a href="#" class="btn btn-primary er fs-6 px-8 py-4"
                            data-bs-toggle="modal"
                            data-bs-target="#kt_modal_new_address">
                            Ajouter un appareil
                        </a>

                    </div>

                    <div class="text-center px-5">
                        <img src="assets/media/illustrations/sketchy-1/19.png"
                            alt=""
                            class="mw-100 h-200px h-sm-325px" />
                    </div>

                </div>

            @endif

        </div>
    </div>
</div>

<!-- MODAL ADD DEVICE -->
<div class="modal fade" id="kt_modal_new_address" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">

            <form class="form" id="kt_modal_new_address_form" method="POST" action="{{ route('appareils.store') }}">
                @csrf

                <div class="modal-header">
                    <h2>Ajouter un appareil</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <span class="svg-icon svg-icon-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none">
                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2"
                                    rx="1" transform="rotate(-45 6 17.3137)" fill="black" />
                                <rect x="7.41422" y="6" width="16" height="2"
                                    rx="1" transform="rotate(45 7.41422 6)" fill="black" />
                            </svg>
                        </span>
                    </div>
                </div>

                @php
                    $societe = auth()->user()->getSociete();
                @endphp

                <div class="modal-body py-10 px-lg-17">

                    <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed mb-9 p-6">
                        <div class="fw-bold">
                            <h4 class="text-gray-900 fw-bolder">
                                {{ $societe ? $societe->nom : 'Toutes les sociétés' }}
                            </h4>
                            <div class="fs-6 text-gray-700">
                                Ajouter un appareil de l'entreprise
                            </div>
                        </div>
                    </div>

                    <div class="row mb-5">
                        <div class="col-md-6">
                            <label class="required fs-5 fw-bold mb-2">Nom de l'appareil</label>
                            <input type="text" class="form-control form-control-solid" name="nom" required />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Marque</label>
                            <input type="text" class="form-control form-control-solid" name="marque" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Type</label>
                            <input type="text" class="form-control form-control-solid" name="type" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Numéro de série</label>
                            <input type="text" class="form-control form-control-solid" name="numero_serie" />
                        </div>
                        <div class="mb-5 fv-row">
															
							<label class="required fs-5 fw-bold mb-2">Date</label>
							<input type="date" class="form-control form-control-solid" name="date" />
						</div>
                    </div>

                </div>

                <div class="modal-footer flex-center">
                    <button type="reset" class="btn btn-light me-3">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        Ajouter
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- MODAL EXPORT -->
<div class="modal fade" id="export_liste" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-500px">
        <div class="modal-content">

            <div class="modal-header">
                <h2 class="fw-bold">Exporter la liste des appareils</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form method="POST">
                    @csrf

                    <select name="format" class="form-select form-select-solid mb-5">
                        <option value="">Sélectionner un format</option>
                        <option value="excel">Excel</option>
                        <option value="pdf">PDF</option>
                    </select>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">Exporter</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

@endsection