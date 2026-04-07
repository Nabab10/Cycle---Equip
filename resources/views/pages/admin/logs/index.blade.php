@extends('layouts.index')

@section('title')
    Gestion du cycle de vie des appareils - Plateforme interne
@endsection

@section('toolbar')
    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
        Adminisatration
        <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
        <small class="text-muted fs-7 fw-bold my-1 ms-1">Liste des logs</small>
    </h1>
@endsection

@section('content')
<div class="card">
									<!--begin::Card header-->
									<div class="card-header border-0 pt-6">
										<!--begin::Card title-->
										<div class="card-title">
											<!--begin::Search-->
                                            <form method="GET" id="searchForm">
											<div class="d-flex align-items-center position-relative my-1">
												<!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
												<span class="svg-icon svg-icon-1 position-absolute ms-6">
													<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
														<rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="black"></rect>
														<path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="black"></path>
													</svg>
												</span>
												<!--end::Svg Icon-->
												<input type="text" id="searchInput" name="search" value="" 
                                            class="form-control form-control-solid w-250px ps-14" 
                                            placeholder="Rechercher...">
											</div>
											</form>
										</div>
										<!--begin::Card title-->
										<!--begin::Card toolbar-->
										<div class="card-toolbar">
											<!--begin::Toolbar-->
											<div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">

												<button type="button" class="btn btn-light-primary me-3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
												<!--begin::Svg Icon | path: icons/duotune/general/gen031.svg-->
												<span class="svg-icon svg-icon-2">
													<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
														<path d="M19.0759 3H4.72777C3.95892 3 3.47768 3.83148 3.86067 4.49814L8.56967 12.6949C9.17923 13.7559 9.5 14.9582 9.5 16.1819V19.5072C9.5 20.2189 10.2223 20.7028 10.8805 20.432L13.8805 19.1977C14.2553 19.0435 14.5 18.6783 14.5 18.273V13.8372C14.5 12.8089 14.8171 11.8056 15.408 10.964L19.8943 4.57465C20.3596 3.912 19.8856 3 19.0759 3Z" fill="black"></path>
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
													<!--end::Header-->
													<!--begin::Separator-->
													<div class="separator border-gray-200"></div>
													<!--end::Separator-->
													<!--begin::Content-->
													<div class="px-7 py-5" data-kt-user-table-filter="form">
														<!--begin::Input group-->
														<div class="mb-10">
															<label class="form-label fs-6 fw-bold">Logs:</label>
															<select name="log" id="societeFilter" class="form-select form-select-solid fw-bolder">
    <option value="">Toutes</option>
    <option value="Connecté">Connecter</option>
    <option value="Déconnecté">Deconnecter</option>
    <option value="Ajouté appareil">Ajouter appareil</option>
    <option value="Modifié appareil">Modifier appareil</option>
    <option value="Supprimé appareil">Supprimer appareil</option>
</select>
														</div>
														<div class="d-flex justify-content-end">
															<button type="reset" class="btn btn-light btn-active-light-primary fw-bold me-2 px-6" data-kt-menu-dismiss="true" data-kt-user-table-filter="reset">Annuler</button>
															<button type="submit" class="btn btn-primary fw-bold px-6" data-kt-menu-dismiss="true" data-kt-user-table-filter="filter">Appliquer</button>
														</div>
														<!--end::Actions-->
													</div>

													</form>
												</div>
          

												<!--end::Add user-->
											</div>

											<!--end::Toolbar-->
										</div>
										<!--end::Card toolbar-->
									</div>
									<!--end::Card header-->
									<!--begin::Card body-->
									<div class="card-body pt-0">
										@include('pages.admin.logs.datapart')
									</div>
									<!--end::Card body-->
								</div>

@endsection

<script>
document.addEventListener('DOMContentLoaded', function () {
    const logsSearchUrl = @json(route('admin.logs.search'));

    const searchInput = document.getElementById('searchInput');
    const actionSelect = document.getElementById('societeFilter'); // select Filter
    const tableBody = document.getElementById('logsTableBody');
    const filterForm = document.getElementById('filterForm');
    let timer;

    // Fonction pour formatter la date en dd/mm/yyyy à HH:MM:SS
    function formatDate(dateString) {
        if (!dateString) return '-';
        const date = new Date(dateString);

        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0'); 
        const year = date.getFullYear();

        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');
        const seconds = String(date.getSeconds()).padStart(2, '0');

        return `${day}/${month}/${year} à ${hours}:${minutes}:${seconds}`;
    }

    // Fonction pour récupérer les logs via AJAX
    function fetchLogs() {
        const query = searchInput.value.trim();
        const action = actionSelect.value;

        let url = `${logsSearchUrl}?search=${encodeURIComponent(query)}&log=${encodeURIComponent(action)}`;

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.json())
            .then(data => renderTable(data))
            .catch(err => console.error('Erreur lors de la recherche:', err));
    }

    // Fonction pour afficher les logs dans le tableau
    function renderTable(data) {
        if (data.length === 0) {
            tableBody.innerHTML = `<tr>
                <td colspan="5" class="text-center">Aucun log trouvé</td>
            </tr>`;
            return;
        }

        let html = '';
        data.forEach(log => {
            let badgeClass = 'badge-light-secondary';
            if (log.action.startsWith('Ajouté appareil')) badgeClass = 'badge-light-primary';
            else if (log.action.startsWith('Modifié appareil')) badgeClass = 'badge-light-warning';
            else if (log.action.startsWith('Supprimé appareil')) badgeClass = 'badge-light-danger';
            else if (log.action === 'Connecté') badgeClass = 'badge-light-success';
            else if (log.action === 'Déconnecté') badgeClass = 'badge-light-danger';

            html += `
                <tr>
                    <td>${log.nom || '-'}</td>
                    <td>${log.prenom || '-'}</td>
                    <td><div class="badge ${badgeClass} fw-bolder">${log.action}</div></td>
                    <td>${log.societe || '-'}</td>
                    <td>${formatDate(log.created_at)}</td>
                </tr>
            `;
        });

        tableBody.innerHTML = html;
    }

    // Recherche dynamique à la frappe
    searchInput.addEventListener('keyup', function () {
        clearTimeout(timer);
        timer = setTimeout(fetchLogs, 300);
    });

    // Filtre action sur changement
    actionSelect.addEventListener('change', fetchLogs);

    // Filtre formulaire submit
    filterForm.addEventListener('submit', function(e) {
        e.preventDefault();
        fetchLogs();
    });

    // Reset filtre
    filterForm.addEventListener('reset', function() {
        setTimeout(fetchLogs, 100); // attendre que le select2 se réinitialise
    });
});
</script>



