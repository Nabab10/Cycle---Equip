<style>
    /* Centrer tout le texte dans le tableau et autoriser le retour à la ligne */
    #appareilsTableBody td,
    #appareilsTableBody th {
        text-align: center;
        vertical-align: middle;
        word-break: break-word;  /* permet de casser les mots longs si nécessaire */
        white-space: normal;     /* autorise le retour à la ligne */
    }
</style>

<table class="table align-middle table-row-dashed fs-6 gy-5">
    <thead>
        <tr style="font-weight: 600">
            <th>Nom</th>
            <th>Marque</th>
            <th>Type</th>
            <th>Serie</th>
            <th>Date réception</th>
            <th>Date mise en service</th>

            @if(auth()->user()->hasRole('tout'))
                <th>Société</th>
            @endif

            <th>Actions</th>
        </tr>
    </thead>

    <tbody id="appareilsTableBody">
        @forelse($appareils->where('statut', 1) as $appareil)
            <tr>
                <td>{{ $appareil->nom }}</td>
                <td>{{ $appareil->marque ?? '-' }}</td>
                <td>{{ $appareil->type ?? '-' }}</td>
                <td>{{ $appareil->numero_serie ?? '-' }}</td>
                <td>{{ $appareil->date_reception ?? '-' }}</td>
                <td>{{ $appareil->date_mise_service ?? '-' }}</td>

                @if(auth()->user()->hasRole('tout'))
                    <td>{{ $appareil->societe->nom ?? '-' }}</td>
                @endif

                <td>
                    <div class="dropdown">
                        <button class="btn btn-light btn-sm dropdown-toggle" data-bs-display="static" type="button" id="dropdownActions{{ $appareil->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                            Actions
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownActions{{ $appareil->id }}">
                            <li>
                                <a class="dropdown-item" href="{{ route('fiche.show', ['id' => $appareil->id]) }}">
                                    <i class="bi bi-eye text-info me-2"></i> Voir la fiche technique
                                </a>
                            </li>

                            @if(!auth()->user()->hasRole('tout'))
                                <li>
                                    <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#kt_modal_create_api_key" data-appareil-id="{{ $appareil->id }}">
                                        <i class="bi bi-plus-circle text-primary me-2"></i> Ajouter une action
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="dropdown-item open-edit-modal"
                                       data-bs-toggle="modal"
                                       data-bs-target="#kt_modal_edit_address"
                                       data-id="{{ $appareil->id }}"
                                       data-nom="{{ $appareil->nom }}"
                                       data-marque="{{ $appareil->marque }}"
                                       data-type="{{ $appareil->type }}"
                                       data-numero_serie="{{ $appareil->numero_serie }}"
                                       data-code_equipement="{{ $appareil->code_equipement }}"
                                       data-designation="{{ $appareil->designation }}"
                                       data-domaine_mesure="{{ $appareil->domaine_mesure }}"
                                       data-plage_mesure="{{ $appareil->plage_mesure }}"
                                       data-bon_commande="{{ $appareil->bon_commande }}"
                                       data-laboratoire="{{ $appareil->laboratoire }}"
                                       data-certificat_numero="{{ $appareil->certificat_numero }}"
                                       data-date_certificat="{{ $appareil->date_certificat }}"
                                       data-periodicite="{{ $appareil->periodicite }}"
                                       data-date_reception="{{ $appareil->date_reception }}"
                                       data-date_mise_service="{{ $appareil->date_mise_service }}">
                                        <i class="bi bi-pencil-square text-warning me-2"></i> Modifier
                                    </a>
                                </li>
                                <li>
                                    <button type="button" class="dropdown-item text-danger open-delete-modal" data-id="{{ $appareil->id }}">
                                        <i class="bi bi-trash text-danger me-2"></i> Supprimer
                                    </button>
                                </li>
                            @endif
                        </ul>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="16" class="text-center">Aucun appareil trouvé</td>
            </tr>
        @endforelse
    </tbody>
</table>


<!-- ================= TON MODAL ORIGINAL (INCHANGÉ) ================= -->
@include('pages.modalaction')

<!-- MODAL EDIT DEVICE -->
<div class="modal fade" id="kt_modal_edit_address" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">

            <form class="form" id="kt_modal_edit_address_form" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h2>Modifier un appareil</h2>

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

                <div class="modal-body py-10 px-lg-17">

                    <div class="row mb-5">

    <div class="col-md-6">
        <label class="required fs-5 fw-bold mb-2">Nom de l'appareil</label>
        <input type="text" class="form-control form-control-solid" name="nom" id="edit_nom" required />
    </div>

    <div class="col-md-6">
        <label class="fs-5 fw-bold mb-2">Marque</label>
        <input type="text" class="form-control form-control-solid" name="marque" id="edit_marque" />
    </div>

    <div class="col-md-6">
        <label class="fs-5 fw-bold mb-2">Type</label>
        <input type="text" class="form-control form-control-solid" name="type" id="edit_type" />
    </div>

    <div class="col-md-6">
        <label class="fs-5 fw-bold mb-2">Numéro de série</label>
        <input type="text" class="form-control form-control-solid" name="numero_serie" id="edit_numero_serie" />
    </div>

    <div class="col-md-6">
        <label class="fs-5 fw-bold mb-2">Code équipement</label>
        <input type="text" class="form-control form-control-solid" name="code_equipement" id="edit_code_equipement" />
    </div>

    <div class="col-md-6">
        <label class="fs-5 fw-bold mb-2">Désignation</label>
        <input type="text" class="form-control form-control-solid" name="designation" id="edit_designation" />
    </div>

    <div class="col-md-6">
        <label class="fs-5 fw-bold mb-2">Domaine de mesure</label>
        <input type="text" class="form-control form-control-solid" name="domaine_mesure" id="edit_domaine_mesure" />
    </div>

    <div class="col-md-6">
        <label class="fs-5 fw-bold mb-2">Plage de mesure</label>
        <input type="text" class="form-control form-control-solid" name="plage_mesure" id="edit_plage_mesure" />
    </div>

    <div class="col-md-6">
        <label class="fs-5 fw-bold mb-2">Fournisseur</label>
        <input type="text" class="form-control form-control-solid" name="fournisseur" id="edit_fournisseur" />
    </div>

    <div class="col-md-6">
        <label class="fs-5 fw-bold mb-2">Bon de commande / Facture</label>
        <input type="text" class="form-control form-control-solid" name="bon_commande" id="edit_bon_commande" />
    </div>

    <div class="col-md-6">
        <label class="fs-5 fw-bold mb-2">Laboratoire</label>
        <input type="text" class="form-control form-control-solid" name="laboratoire" id="edit_laboratoire" />
    </div>

    <div class="col-md-6">
        <label class="fs-5 fw-bold mb-2">N° certificat</label>
        <input type="text" class="form-control form-control-solid" name="certificat_numero" id="edit_certificat_numero" />
    </div>

    <div class="col-md-6">
        <label class="fs-5 fw-bold mb-2">Date certificat</label>
        <input type="date" class="form-control form-control-solid" name="date_certificat" id="edit_date_certificat" />
    </div>

    <div class="col-md-6">
        <label class="fs-5 fw-bold mb-2">Périodicité (mois)</label>
        <input type="number" class="form-control form-control-solid" name="periodicite" id="edit_periodicite" />
    </div>

    <div class="col-md-6">
        <label class="fs-5 fw-bold mb-2">Date réception</label>
        <input type="date" class="form-control form-control-solid" name="date_reception" id="edit_date_reception" />
    </div>

    <div class="col-md-6">
        <label class="fs-5 fw-bold mb-2">Date mise en service</label>
        <input type="date" class="form-control form-control-solid" name="date_mise_service" id="edit_date_mise_service" />
    </div>

</div>

                </div>

                <div class="modal-footer flex-center">
                    <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal">Annuler</button>

                    <button type="submit" class="btn btn-primary">
                        Mettre à jour
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-400px">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Confirmation</h5>
                <button type="button" class="btn btn-sm btn-icon" data-bs-dismiss="modal">
                    ✕
                </button>
            </div>

            <div class="modal-body text-center">
                <p class="mb-0">Voulez-vous vraiment supprimer cet appareil ?</p>
            </div>

            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    Annuler
                </button>

                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Oui, supprimer
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>


<!-- ================= SCRIPT ================= -->



<script>
document.addEventListener('DOMContentLoaded', function () {

    // === MODAL AJOUT ACTION ===
    const addForm = document.getElementById('kt_modal_create_api_key_form');
    const categorie = $('#categorie'); // Select2
    const autreContainer = $('#autre_container');
    const autreInput = addForm.querySelector('input[name="autre"]');
    const dateAction = addForm.querySelector('input[name="date_action"]');

    function toggleAutre() {
        if (categorie.val() === 'autre') {
            autreContainer.show();
        } else {
            autreContainer.hide();
            autreInput.value = '';
            $(autreInput).removeClass('is-invalid').siblings('.invalid-feedback').remove();
        }
    }

    // Initial toggle au chargement
    toggleAutre();

    // Change event pour Select2
    categorie.on('change', toggleAutre);

    // Validation au submit
    addForm.addEventListener('submit', function(e) {
        let hasError = false;

        // Supprimer les erreurs précédentes
        $(addForm).find('.invalid-feedback').remove();
        $(addForm).find('.is-invalid').removeClass('is-invalid');

        // --- Validation catégorie ---
        if (!categorie.val()) {
            const feedback = $('<div class="invalid-feedback d-block">Veuillez sélectionner une action.</div>');
            $(categorie).addClass('is-invalid').parent().append(feedback);
            hasError = true;
        }

        // --- Validation "Autre" ---
        if (categorie.val() === 'autre' && !autreInput.value.trim()) {
            const feedback = $('<div class="invalid-feedback d-block">Veuillez préciser l\'action.</div>');
            $(autreInput).addClass('is-invalid').parent().append(feedback);
            hasError = true;
        }

        // --- Validation date_action ---
        if (!dateAction.value.trim()) {
            const feedback = $('<div class="invalid-feedback d-block">Veuillez renseigner la date de l\'action.</div>');
            $(dateAction).addClass('is-invalid').parent().append(feedback);
            hasError = true;
        }

        if (hasError) {
            e.preventDefault();
            e.stopPropagation();
            // Assurer que le modal reste ouvert
            const modalEl = document.getElementById('kt_modal_create_api_key');
            const modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (!modalInstance) new bootstrap.Modal(modalEl).show();
        }
    });

    // Pré-remplissage ID appareil lors de l'ouverture du modal
    const addModal = document.getElementById('kt_modal_create_api_key');
    addModal.addEventListener('show.bs.modal', function(event) {
        let button = event.relatedTarget;
        if (!button) button = document.querySelector('[data-bs-target="#kt_modal_create_api_key"].active');
        if (button) {
            const appareilId = button.getAttribute('data-appareil-id');
            document.getElementById('appareil_id').value = appareilId;
        }
    });

    // === MODAL EDIT ===
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.open-edit-modal');
        if (btn) {
            const form = document.getElementById('kt_modal_edit_address_form');
            form.action = '/appareils/' + btn.dataset.id;

            // Remplir les champs
document.getElementById('edit_nom').value = btn.dataset.nom ?? '';
document.getElementById('edit_marque').value = btn.dataset.marque ?? '';
document.getElementById('edit_type').value = btn.dataset.type ?? '';
document.getElementById('edit_numero_serie').value = btn.dataset.numero_serie ?? '';
document.getElementById('edit_code_equipement').value = btn.dataset.code_equipement ?? '';
document.getElementById('edit_designation').value = btn.dataset.designation ?? '';
document.getElementById('edit_domaine_mesure').value = btn.dataset.domaine_mesure ?? '';
document.getElementById('edit_plage_mesure').value = btn.dataset.plage_mesure ?? '';
document.getElementById('edit_bon_commande').value = btn.dataset.bon_commande ?? '';
document.getElementById('edit_laboratoire').value = btn.dataset.laboratoire ?? '';
document.getElementById('edit_certificat_numero').value = btn.dataset.certificat_numero ?? '';
document.getElementById('edit_date_certificat').value = btn.dataset.date_certificat ?? '';
document.getElementById('edit_periodicite').value = btn.dataset.periodicite ?? '';
document.getElementById('edit_date_reception').value = btn.dataset.date_reception ?? '';
document.getElementById('edit_date_mise_service').value = btn.dataset.date_mise_service ?? '';
            
        }
    });

    // === MODAL DELETE ===
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.open-delete-modal');
        if (btn) {
            const form = document.getElementById('deleteForm');
            form.action = '/appareils/' + btn.dataset.id;

            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }
    });

    // === DROPDOWN MENU LINKS ===
    // Stop propagation seulement pour les vrais dropdowns, pas pour les boutons modals
    document.querySelectorAll('.dropdown-menu .menu-link').forEach(function(link) {
    // Seulement si le lien ouvre un modal, on stoppe
    if (link.classList.contains('open-session-modal') || link.classList.contains('open-edit-modal') || link.classList.contains('open-delete-modal')) {
        link.addEventListener('click', function(e) {
            e.stopPropagation(); // Empêche le dropdown de se fermer pour ces liens
        });
    }
});

document.querySelectorAll('.menu-link.no-stop').forEach(link => {
    link.addEventListener('click', function(e){
        e.preventDefault(); // 🔥 on prend le contrôle

        const url = this.getAttribute('href');

        const menuTrigger = this.closest('[data-kt-menu-trigger="click"]');
        if(menuTrigger && typeof KTMenu !== 'undefined') {
            const menuInstance = KTMenu.getInstance(menuTrigger);
            if(menuInstance) menuInstance.hide();
        }

        // 🔥 navigation forcée
        window.location.href = url;
    });
});
document.addEventListener('DOMContentLoaded', function () {
    // Initialiser tous les menus de type KTMenu
    document.querySelectorAll('[data-kt-menu-trigger="click"]').forEach(function(menuEl){
        new KTMenu(menuEl);
    });
});


});
</script>