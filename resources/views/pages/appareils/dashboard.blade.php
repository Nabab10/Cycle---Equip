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
    @php
        $hasAppareils = isset($appareils) && $appareils->count() > 0;
        $canAddAppareil = auth()->user()?->can('appareils.add');
        $canExportAppareil = auth()->user()?->can('appareils.export');
    @endphp
    <div class="card">
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <form method="GET" id="searchForm">
                    <div class="d-flex align-items-center position-relative my-1">
                        <span class="svg-icon svg-icon-1 position-absolute ms-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="black"></rect>
                                <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="black"></path>
                            </svg>
                        </span>
                        <input type="text" id="searchInput" data-kt-user-table-filter="search" class="form-control form-control-solid w-250px ps-14" placeholder="{{ $hasAppareils ? 'Rechercher...' : 'Aucun appareil disponible' }}" value="{{ request('search') }}" @if(!$hasAppareils) disabled aria-disabled="true" @endif>
                    </div>
                </form>
            </div>
            <div class="card-toolbar">
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <button type="button" class="btn me-3 {{ $hasAppareils ? 'btn-light-primary' : 'btn-secondary disabled' }}" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" @if(!$hasAppareils) disabled aria-disabled="true" @endif>
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19.0759 3H4.72777C3.95892 3 3.47768 3.83148 3.86067 4.49814L8.56967 12.6949C9.17923 13.7559 9.5 14.9582 9.5 16.1819V19.5072C9.5 20.2189 10.2223 20.7028 10.8805 20.432L13.8805 19.1977C14.2553 19.0435 14.5 18.6783 14.5 18.273V13.8372C14.5 12.8089 14.8171 11.8056 15.408 10.964L19.8943 4.57465C20.3596 3.912 19.8856 3 19.0759 3Z" fill="black"></path>
                            </svg>
                        </span>
                        Filter
                    </button>
                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true">
                        <form method="GET" action="{{ route('appareils.index') }}" class="px-7 py-5" id="filterForm">
                            <input type="hidden" name="search" value="{{ request('search') }}">
                            <div class="px-7 py-5">
                                <div class="fs-5 text-dark fw-bolder">Option de filtrage</div>
                            </div>
                            <div class="separator border-gray-200"></div>
                            <div class="px-7 py-5" data-kt-user-table-filter="form">
                                @if(auth()->user()?->can('appareils.view_all'))
                                    <div class="mb-10">
                                        <label class="form-label fs-6 fw-bold">Société:</label>
                                        <select class="form-select form-select-solid fw-bolder select2-hidden-accessible" data-kt-select2="true" data-placeholder="Selectionnez une option" data-allow-clear="true" data-kt-user-table-filter="role" data-hide-search="true" data-select2-id="select2-data-10-ekx5" tabindex="-1" aria-hidden="true" name="societe" id="societeFilter">
                                            <option value="">Toutes les sociétés</option>
                                            @foreach ($societes as $societe)
                                                <option value="{{ $societe->id }}" {{ request('societe') == $societe->id ? 'selected' : '' }}>
                                                    {{ $societe->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif
                                <div class="mb-10">
                                    <label class="form-label fs-6 fw-bold">Statut :</label>
                                    <select 
                                        class="form-select form-select-solid fw-bolder"
                                        name="status"
                                        id="statusFilter"
                                        data-control="select2"
                                        data-placeholder="Filtrer par statut"
                                        data-hide-search="true"
                                    >
                                        <option></option>
                                        <option value="" {{ request('status') === null || request('status') === '' ? 'selected' : '' }}>
                                            Tous
                                        </option>
                                        <option value="1" {{ (string) request('status') === '1' ? 'selected' : '' }}>
                                            Actif
                                        </option>
                                        <option value="0" {{ (string) request('status') === '0' ? 'selected' : '' }}>
                                            Inactif
                                        </option>
                                    </select>
                                </div>
                                <div class="mb-10">
                                    <label class="form-label fs-6 fw-bold">Entrepot :</label>
                                    <select class="form-select form-select-solid fw-bolder"
                                        name="entrepot" id="entrepotFilter" data-control="select2"
                                        data-hide-search="true">
                                        <option value="">Tous</option>
                                        @foreach($entrepots as $entrepot)
                                            <option value="{{ $entrepot->nom }}" {{ request('entrepot') === $entrepot->nom ? 'selected' : '' }}>
                                                {{ $entrepot->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-10">
                                    <label class="form-label fs-6 fw-bold">Statut Infos :</label>
                                    <select class="form-select form-select-solid fw-bolder"
                                        name="statut_info"
                                        id="statutInfoFilter"
                                        data-control="select2"
                                        data-placeholder="Filtrer par statut infos"
                                        data-hide-search="true">

                                        <option value="">Tous</option>

                                        <option value="1" {{ request('statut_info') === '1' ? 'selected' : '' }}>
                                            Complet
                                        </option>

                                        <option value="0" {{ request('statut_info') === '0' ? 'selected' : '' }}>
                                            Incomplet
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                    @if($canExportAppareil)
                        <button type="button" class="btn me-3 {{ $hasAppareils ? 'btn-light-primary' : 'btn-secondary disabled' }}" data-bs-toggle="modal" data-bs-target="#export_liste" @if(!$hasAppareils) disabled aria-disabled="true" @endif>
                            <span class="svg-icon svg-icon-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <rect opacity="0.3" x="12.75" y="4.25" width="12" height="2" rx="1" transform="rotate(90 12.75 4.25)" fill="black"></rect>
                                    <path d="M12.0573 6.11875L13.5203 7.87435C13.9121 8.34457 14.6232 8.37683 15.056 7.94401C15.4457 7.5543 15.4641 6.92836 15.0979 6.51643L12.4974 3.59084C12.0996 3.14332 11.4004 3.14332 11.0026 3.59084L8.40206 6.51643C8.0359 6.92836 8.0543 7.5543 8.44401 7.94401C8.87683 8.37683 9.58785 8.34458 9.9797 7.87435L11.4427 6.11875C11.6026 5.92684 11.8974 5.92684 12.0573 6.11875Z" fill="black"></path>
                                    <path d="M18.75 8.25H17.75C17.1977 8.25 16.75 8.69772 16.75 9.25C16.75 9.80228 17.1977 10.25 17.75 10.25C18.3023 10.25 18.75 10.6977 18.75 11.25V18.25C18.75 18.8023 18.3023 19.25 17.75 19.25H5.75C5.19772 19.25 4.75 18.8023 4.75 18.25V11.25C4.75 10.6977 5.19771 10.25 5.75 10.25C6.30229 10.25 6.75 9.80228 6.75 9.25C6.75 8.69772 6.30229 8.25 5.75 8.25H4.75C3.64543 8.25 2.75 9.14543 2.75 10.25V19.25C2.75 20.3546 3.64543 21.25 4.75 21.25H18.75C19.8546 21.25 20.75 20.3546 20.75 19.25V10.25C20.75 9.14543 19.8546 8.25 18.75 8.25Z" fill="#C4C4C4"></path>
                                </svg>
                            </span>
                            Export
                        </button>
                    @endif

                    @if($canAddAppareil)
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_new_address">
                            <span class="svg-icon svg-icon-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="black"></rect>
                                    <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black"></rect>
                                </svg>
                            </span>
                            Ajouter
                        </button>
                    @endif
                </div>
            </div>
        </div>
        <div class="card-body pt-0">
            <div class="card-body py-4">
                @if ($hasAppareils)
                    <div id="kt_table_users_wrapper" class="dt-container dt-bootstrap5 dt-empty-footer">
                        <div id="datapart-container">
                            @include('pages.appareils.partials.table')
                        </div>
                    </div>
                @else
                    <div class="card-px text-center pt-20 pb-5">
                        @if($canAddAppareil)
                            <h2 class="fs-2x fw-bolder mb-0">Ajouter un appareil</h2>
                        @else
                            <h2 class="fs-2x fw-bolder mb-0">Aucun appareil disponible</h2>
                        @endif
                        <p class="text-gray-400 fs-4 fw-bold py-7">
                            Aucun appareil disponible pour l'entreprise
                            @if($canAddAppareil)
                                <br />Cliquez pour ajouter
                            @endif
                        </p>
                        @if($canAddAppareil)
                            <a href="#" class="btn btn-primary er fs-6 px-8 py-4" data-bs-toggle="modal" data-bs-target="#kt_modal_new_address">
                                Ajouter un appareil
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
    <script>
        window.userHasRoleTout = @json(auth()->user()->can('appareils.view_all'));
        window.csrf_token = "{{ csrf_token() }}";
        window.routes = {
            fiche: "{{ route('fiche.show', ['id' => '__ID__']) }}"
        };
    </script>
    @if($canAddAppareil)
        @include('pages.appareils.modal.add_appareil')
    @endif
    @if($canExportAppareil)
        @include('pages.appareils.modal.export')
    @endif
    @include('pages.appareils.modal.action')
    @include('pages.appareils.modal.edit')
    @include('pages.appareils.modal.delete')
    @include('pages.appareils.modal.restore')
@endsection

@section('scripts')
    @include('pages.appareils.scripts')
@endsection
