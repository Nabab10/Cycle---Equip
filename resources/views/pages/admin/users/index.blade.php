@extends('layouts.index')

@section('title')
    Gestion du cycle de vie des appareils - Plateforme interne
@endsection

@section('toolbar')
    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
        Adminisatration
        <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
        <small class="text-muted fs-7 fw-bold my-1 ms-1">Liste des utilisateurs</small>
    </h1>
@endsection

@section('content')
    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <form method="GET" id="searchForm">
                    <div class="d-flex align-items-center position-relative my-1">
                        <span class="svg-icon svg-icon-1 position-absolute ms-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1"
                                    transform="rotate(45 17.0365 15.1223)" fill="black"></rect>
                                <path
                                    d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                    fill="black"></path>
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                        <input type="text" id="searchInput" name="search" value="{{ request('search') }}"
                            class="form-control form-control-solid w-250px ps-14" placeholder="Rechercher...">
                    </div>
                </form>
            </div>
            <!--begin::Card title-->
            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">

                    <button type="button" class="btn btn-light-primary me-3" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <!--begin::Svg Icon | path: icons/duotune/general/gen031.svg-->
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path
                                    d="M19.0759 3H4.72777C3.95892 3 3.47768 3.83148 3.86067 4.49814L8.56967 12.6949C9.17923 13.7559 9.5 14.9582 9.5 16.1819V19.5072C9.5 20.2189 10.2223 20.7028 10.8805 20.432L13.8805 19.1977C14.2553 19.0435 14.5 18.6783 14.5 18.273V13.8372C14.5 12.8089 14.8171 11.8056 15.408 10.964L19.8943 4.57465C20.3596 3.912 19.8856 3 19.0759 3Z"
                                    fill="black"></path>
                            </svg>
                        </span>
                        <!--end::Svg Icon-->Filter</button>
                    <!--begin::Menu 1-->
                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true">
                        <form method="GET" action="" class="px-7 py-5" id="filterForm">
                            <input type="hidden" name="search" value="">
                            <div class="px-7 py-5">
                                <div class="fs-5 text-dark fw-bolder">Option de filtrage</div>
                            </div>
                            <div class="separator border-gray-200"></div>
                            <div class="px-7 py-5" data-kt-user-table-filter="form">
                                <!--begin::Input group-->
                                <div class="mb-10">
                                    <label class="form-label fs-6 fw-bold">Société:</label>
                                    <select class="form-select form-select-solid fw-bolder select2-hidden-accessible"
                                        data-kt-select2="true" data-placeholder="Selectionnez une option"
                                        data-allow-clear="true" data-kt-user-table-filter="role" data-hide-search="true"
                                        data-select2-id="select2-data-10-ekx5" tabindex="-1" aria-hidden="true"
                                        name="societe" id="societeFilter">
                                        <option value="">Toutes</option>
                                        @foreach($societes as $societe)
                                            <option value="{{ $societe->id }}">{{ $societe->nom }}</option>
                                        @endforeach

                                    </select>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="reset" class="btn btn-light btn-active-light-primary fw-bold me-2 px-6"
                                        data-kt-menu-dismiss="true" data-kt-user-table-filter="reset">Annuler</button>
                                    <button type="submit" class="btn btn-primary fw-bold px-6" data-kt-menu-dismiss="true"
                                        data-kt-user-table-filter="filter">Appliquer</button>
                                </div>
                                <!--end::Actions-->
                            </div>

                        </form>
                    </div>

                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#kt_modal_new_user">
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1"
                                    transform="rotate(-90 11.364 20.364)" fill="black"></rect>
                                <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black"></rect>
                            </svg>
                        </span>
                        <!--end::Svg Icon-->Ajouter un utilisateur</button>
                </div>
            </div>
        </div>
        <div class="card-body pt-0">
            @include('pages.admin.users.datapart')
        </div>
    </div>
    @include('pages.admin.users.modals.add_user')
    @include('pages.admin.users.modals.edit_user')
    @include('pages.admin.users.modals.delete_user')
    @include('pages.admin.users.modals.reset_mot_passe')
@endsection

{{-- <script>
    document.addEventListener('DOMContentLoaded', function () {
        const usersSearchUrl = @json(route('admin.users.search'));
        const searchInput = document.getElementById('searchInput');
        const societeFilter = document.getElementById('societeFilter');
        const tableBody = document.getElementById('appareilsTableBody');
        let timer;
        function renderTable(data) {
            let html = '';

            if (data.length > 0) {
                data.forEach(user => {
                    html += `
            <tr>
                <td>${user.nom}</td>
                <td>${user.prenom}</td>
                <td>${user.email}</td>
                <td>${user.poste ?? '-'}</td>
                <td>${user.societe ? user.societe.nom : '-'}</td>
                <td class="text-end">

                    <a href="#" 
                       class="btn btn-light btn-active-light-primary btn-sm"
                       data-kt-menu-trigger="click"
                       data-kt-menu-placement="bottom-end">
                        Actions
                    </a>

                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-150px py-4"
                         data-kt-menu="true">

                        <div class="menu-item px-3">
                            <a class="menu-link px-3"
                               data-bs-toggle="modal"
                               data-bs-target="#modalResetPassword"
                               data-id="${user.id}"
                               data-nom="${user.nom}">
                               Réinitialiser
                            </a>
                        </div>

                        <div class="menu-item px-3">
                            <a class="menu-link px-3"
                               data-bs-toggle="modal"
                               data-bs-target="#modalEditUser"
                               data-id="${user.id}"
                               data-nom="${user.nom}"
                               data-prenom="${user.prenom}"
                               data-email="${user.email}"
                               data-poste="${user.poste}">
                               Modifier
                            </a>
                        </div>

                        <div class="menu-item px-3">
                            <a class="menu-link px-3"
                               data-bs-toggle="modal"
                               data-bs-target="#modalDeleteUser"
                               data-id="${user.id}"
                               data-nom="${user.nom}">
                               Supprimer
                            </a>
                        </div>

                    </div>

                </td>
            </tr>`;
                });
            } else {
                html = `
        <tr>
            <td colspan="6" class="text-center">
                Aucun utilisateur trouvé
            </td>
        </tr>`;
            }

            tableBody.innerHTML = html;

            // 🔥 IMPORTANT : réinitialiser les menus KT
            KTMenu.createInstances();
        }

        function fetchUsers() {
            const search = searchInput.value.trim();
            const societe = societeFilter.value;

            console.log("SOC:", societe);

            let url = `${usersSearchUrl}?`;

            if (search !== '') {
                url += `search=${encodeURIComponent(search)}&`;
            }

            if (societe !== '') {
                url += `societe=${societe}`;
            }

            console.log(url);

            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(res => res.json())
                .then(data => renderTable(data))
                .catch(err => console.error(err));
        }

        // 🔍 Recherche dynamique
        searchInput.addEventListener('keyup', function () {
            clearTimeout(timer);
            timer = setTimeout(fetchUsers, 300);
        });

        // 🎯 Filtre société
        societeFilter.addEventListener('change', fetchUsers);

        const filterForm = document.getElementById('filterForm');

        if (filterForm) {
            filterForm.addEventListener('submit', function (e) {
                e.preventDefault();
                fetchUsers();
            });
        }

    });

    const filterContainer = document.querySelector('[data-kt-user-table-filter="form"]');
    const parentForm = filterContainer ? filterContainer.closest('form') : null;
    if (parentForm) {
        parentForm.addEventListener('submit', function (e) {
            e.preventDefault();
            fetchUsers();
        });
    }
</script> --}}

@section('scripts')
@include('pages.admin.users.scripts')
@endsection