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
                    @if(!auth()->user()->hasRole('tout'))
                        <button type="button" class="btn btn-success"
                            data-bs-toggle="modal" data-bs-target="#kt_modal_new_address">
                            <i class="bi bi-plus-circle me-1"></i> Ajouter un appareil
                        </button>
                    @endif

                    @if(auth()->user()->hasRole('tout'))
                        <!-- FILTER -->
                        <button type="button" class="btn btn-light-primary" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <i class="bi bi-funnel me-1"></i> Filtrer
                        </button>

                        <div class="menu menu-sub menu-sub-dropdown w-300px" data-kt-menu="true">
                            <form method="GET" action="{{ route('appareils.index') }}" class="px-7 py-5">
                                <input type="hidden" name="search" value="{{ request('search') }}">
                                <div class="mb-5">
                                    <label class="form-label fw-semibold">Entreprises :</label>
                                    <select name="societe" class="form-select form-select-solid">
                                        <option value="">Toutes</option>
                                        @foreach($societes as $societe)
                                            <option value="{{ $societe->id }}" 
                                                {{ request('societe') == $societe->id ? 'selected' : '' }}>
                                                {{ $societe->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <a href="#" class="btn btn-light me-3" data-kt-menu-dismiss="true">Annuler</a>
                                    <button type="submit" class="btn btn-primary">Appliquer</button>
                                </div>
                            </form>
                        </div>
                    @endif

                    <!-- EXPORT -->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#export_liste">
                        <i class="bi bi-download fs-2 me-2"></i> Exporter
                    </button>
                </div>
            </div>

            <!-- BODY : TABLE OU MESSAGE "Aucun appareil" -->
            <div class="card-body py-4">
                @if(isset($appareils) && $appareils->count() > 0)
                    <!-- TABLE -->
                    <div id="kt_table_users_wrapper" class="dt-container dt-bootstrap5 dt-empty-footer">
                        <div id="datapart-container">
                            @include('pages.datapart')
                        </div>
                    </div>
                @else
                    @if(auth()->user()->hasRole('tout'))
                        <p class="fs-5 fw-bold text-gray-600 text-center">Aucun appareil disponible</p>
                    @else
                        <!-- EMPTY STATE POUR LES AUTRES ROLES -->
                        <div class="card-px text-center pt-20 pb-5">
                            <h2 class="fs-2x fw-bolder mb-0">Ajouter un appareil</h2>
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
                    @endif
                @endif
            </div>

        </div>
    </div>
</div>

<!-- MODAL ADD DEVICE -->
@include('pages.modalappareil')

<!-- MODAL EXPORT -->
<div class="modal fade" id="export_liste" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-500px">
        <div class="modal-content">

            <div class="modal-header">
                <h2 class="fw-bold">Exporter la liste des appareils</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form method="POST" action="{{ route('appareils.export') }}">
    @csrf
    <input type="hidden" name="search" value="{{ request('search') }}">
    <input type="hidden" name="societe" value="{{ request('societe') }}">

    <select name="format" class="form-select form-select-solid mb-5" required>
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    // ==============================
    // Validation du formulaire
    // ==============================
    const form = document.getElementById('appareilForm');

    form.addEventListener('submit', function (e) {
        const nom = this.nom.value.trim();
        const date = this.date.value.trim();
        let hasError = false;

        // Supprimer les anciens messages d'erreur
        this.querySelectorAll('.text-danger').forEach(el => el.remove());

        if (!nom) {
            const div = document.createElement('div');
            div.classList.add('text-danger', 'mt-1');
            div.textContent = "Le nom de l'appareil est obligatoire.";
            this.nom.parentNode.appendChild(div);
            hasError = true;
        }

        if (!date) {
            const div = document.createElement('div');
            div.classList.add('text-danger', 'mt-1');
            div.textContent = "La date de mise en service est obligatoire.";
            this.date.parentNode.appendChild(div);
            hasError = true;
        }

        if (hasError) {
            e.preventDefault(); // Empêche la soumission si erreur
            e.stopPropagation(); // Empêche la fermeture du modal
        }
    });

    // ==============================
    // Variables globales
    // ==============================
    const isAdmin = @json(auth()->user()->hasRole('tout'));
    const searchInput = document.getElementById('searchInput');
    const tableBody = document.getElementById('appareilsTableBody');
    let timer;

    // ==============================
    // Fonction pour afficher la table
    // ==============================
    function renderTable(data) {
        let html = '';

        if (data.length > 0) {
            data.forEach(appareil => {
                html += `
                    <tr>
                        <td>${appareil.nom || '-'}</td>
                        <td>${appareil.marque || '-'}</td>
                        <td>${appareil.type || '-'}</td>
                        <td>${appareil.numero_serie || '-'}</td>
                        
                        <td>${appareil.date_reception || '-'}</td>
                        <td>${appareil.date_mise_service || '-'}</td>
                        ${isAdmin ? `<td>${appareil.societe ? appareil.societe.nom : '-'}</td>` : ''}
                        
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm dropdown-toggle"
                                        data-bs-display="static"
                                        type="button"
                                        data-bs-toggle="dropdown">
                                    Actions
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="/fiches/${appareil.id}">
                                            <i class="bi bi-eye text-info me-2"></i> Voir la fiche technique
                                        </a>
                                    </li>

                                    ${!isAdmin ? `

                                    <li>
                    <a href="#"
                       class="dropdown-item"
                       data-bs-toggle="modal"
                       data-bs-target="#kt_modal_create_api_key"
                       data-appareil-id="${appareil.id}">
                        <i class="bi bi-plus-circle text-primary me-2"></i> Ajouter une action
                    </a>
                </li>
                                    <li>
                                        <a href="#"
                                        class="dropdown-item open-edit-modal"
                                        data-bs-toggle="modal"
                                        data-bs-target="#kt_modal_edit_address"
                                        data-id="${appareil.id}"
                                        data-nom="${appareil.nom}"
                                        data-marque="${appareil.marque}"
                                        data-type="${appareil.type}"
                                        data-numero_serie="${appareil.numero_serie}"
                                        data-code_equipement="${appareil.code_equipement}"
                                        data-designation="${appareil.designation}"
                                        data-domaine_mesure="${appareil.domaine_mesure}"
                                        data-plage_mesure="${appareil.plage_mesure}"
                                        data-bon_commande="${appareil.bon_commande}"
                                        data-laboratoire="${appareil.laboratoire}"
                                        data-certificat_numero="${appareil.certificat_numero}"
                                        data-date_certificat="${appareil.date_certificat}"
                                        data-periodicite="${appareil.periodicite}"
                                        data-date_reception="${appareil.date_reception}"
                                        data-date_mise_service="${appareil.date_mise_service}">
                                            <i class="bi bi-pencil-square text-warning me-2"></i> Modifier
                                        </a>
                                    </li>
                                    <li>
                                        <button type="button"
                                                class="dropdown-item text-danger open-delete-modal"
                                                data-id="${appareil.id}">
                                            <i class="bi bi-trash text-danger me-2"></i> Supprimer
                                        </button>
                                    </li>
                                    
                                    ` : ''}
                                </ul>
                            </div>
                        </td>
                    </tr>
                `;
            });
        } else {
            html = `<tr>
                        <td colspan="${isAdmin ? 7 : 8}" class="text-center">
                            Aucun appareil trouvé
                        </td>
                    </tr>`;
        }

        tableBody.innerHTML = html;
    }

    // ==============================
    // Recherche dynamique
    // ==============================
    searchInput.addEventListener('keyup', function () {
        clearTimeout(timer);

        timer = setTimeout(() => {
            const query = searchInput.value.trim();
            let url = '/recherche-appareils';

            if (query !== '') {
                url += `?search=${encodeURIComponent(query)}`;
            }

            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(response => {
                    if (!response.ok) throw new Error(`Erreur HTTP: ${response.status}`);
                    return response.json();
                })
                .then(data => renderTable(data))
                .catch(err => {
                    console.error('Erreur lors de la recherche:', err);
                    tableBody.innerHTML = `<tr>
                        <td colspan="${isAdmin ? 7 : 6}" class="text-center text-danger">
                            Erreur lors de la recherche
                        </td>
                    </tr>`;
                });

        }, 300);
    });
});
</script>


