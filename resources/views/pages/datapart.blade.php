<table class="table align-middle table-row-dashed fs-6 gy-5">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Marque</th>
            <th>Type</th>
            <th>Serie</th>

            @if(auth()->user()->hasRole('tout'))
                <th>Société</th>
            @endif

            <th>Date</th>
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

                @if(auth()->user()->hasRole('tout'))
                    <td>{{ $appareil->societe->nom ?? '-' }}</td>
                @endif

                <td>{{ $appareil->date ?? '-' }}</td>

                <td>
    <div class="dropdown">
        <button class="btn btn-light btn-sm dropdown-toggle"  data-bs-display="static"  type="button" id="dropdownActions{{ $appareil->id }}" data-bs-toggle="dropdown" aria-expanded="false">
            Actions
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownActions{{ $appareil->id }}">
            <!-- Voir la fiche technique -->
            <li>
                <a class="dropdown-item" href="{{ route('fiche.show', ['id' => $appareil->id]) }}">
                    <i class="bi bi-eye text-info me-2"></i> Voir la fiche technique
                </a>
            </li>

            @if(!auth()->user()->hasRole('tout'))
            <!-- Ajouter une action -->
            <li>
                <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#kt_modal_create_api_key" data-appareil-id="{{ $appareil->id }}">
                    <i class="bi bi-plus-circle text-primary me-2"></i> Ajouter une action
                </a>
            </li>
            <!-- Modifier -->
            <li>
                <a href="#" class="dropdown-item open-edit-modal"
                   data-bs-toggle="modal"
                   data-bs-target="#kt_modal_edit_address"
                   data-id="{{ $appareil->id }}"
                   data-nom="{{ $appareil->nom }}"
                   data-marque="{{ $appareil->marque }}"
                   data-type="{{ $appareil->type }}"
                   data-numero_serie="{{ $appareil->numero_serie }}"
                   data-date="{{ $appareil->date }}">
                    <i class="bi bi-pencil-square text-warning me-2"></i> Modifier
                </a>
            </li>
            <!-- Supprimer -->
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
                <td colspan="7" class="text-center">
                    Aucun appareil trouvé
                </td>
            </tr>
        @endforelse
    </tbody>
</table>


<!-- ================= TON MODAL ORIGINAL (INCHANGÉ) ================= -->

                @php
                    $societe = auth()->user()->getSociete();
                @endphp

<div class="modal fade" id="kt_modal_create_api_key" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">

            <div class="modal-header" id="kt_modal_create_api_key_header">
                <h2>Ajouter une action</h2>

                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <span class="svg-icon svg-icon-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24">
                            <rect opacity="0.5" x="6" y="17.3" width="16" height="2" rx="1"
                                  transform="rotate(-45 6 17.3)" fill="black" />
                            <rect x="7.4" y="6" width="16" height="2" rx="1"
                                  transform="rotate(45 7.4 6)" fill="black" />
                        </svg>
                    </span>
                </div>
            </div>

           <form id="kt_modal_create_api_key_form" class="form" method="POST" action="{{ route('actions.store') }}">
             @csrf
                
                <!-- 🔥 ID APPAREIL -->
                <input type="hidden" name="appareil_id" id="appareil_id" value="{{ old('appareil_id') }}">

                <div class="modal-body py-10 px-lg-17">

                    <div class="scroll-y me-n7 pe-7"
                         id="kt_modal_create_api_key_scroll"
                         data-kt-scroll="true">

                        <!-- Notice -->
                        <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed mb-10 p-6">
                            <div class="fw-bold">
                                <h4 class="text-gray-900 fw-bolder">{{ $societe ? $societe->nom : 'Toutes les sociétés' }}</h4>
                                <div class="fs-6 text-gray-700">
                                    Enregistrer les actions réalisées sur l’appareil
                                </div>
                            </div>
                        </div>

                        <!-- Category -->
                        <!-- Category -->
<div class="d-flex flex-column mb-10 fv-row position-relative">
    <label class="required fs-5 fw-bold mb-2">Action réalisée</label>

    <select name="categorie"
            id="categorie"
            data-control="select2"
            class="form-select form-select-solid @error('categorie') is-invalid @enderror">

        <option value="">Sélectionnez une action</option>
        <option value="Reparation" {{ old('categorie') == 'Reparation' ? 'selected' : '' }}>Réparation</option>
        <option value="Visite" {{ old('categorie') == 'Visite' ? 'selected' : '' }}>Visite technique</option>
        <option value="autre" {{ old('categorie') == 'autre' ? 'selected' : '' }}>Autre</option>
    </select>

    @error('categorie')
        <div class="invalid-feedback d-flex align-items-center mt-1">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            {{ $message }}
        </div>
    @enderror
</div>

<!-- Autres -->
<div class="mb-5 fv-row position-relative" id="autre_container" style="display:none;">
    <label class="fs-5 fw-bold mb-2">Préciser</label>

    <input type="text"
           name="autre"
           value="{{ old('autre') }}"
           class="form-control form-control-solid @error('autre') is-invalid @enderror" />

    @error('autre')
        <div class="invalid-feedback d-flex align-items-center mt-1">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            {{ $message }}
        </div>
    @enderror
</div>

<!-- Date de l'action -->
<div class="mb-5 fv-row position-relative">
    <label class="required fs-5 fw-bold mb-2">Date de l'action</label>

    <input type="date"
           name="date_action"
           value="{{ old('date_action') }}"
           class="form-control form-control-solid @error('date_action') is-invalid @enderror" />

    @error('date_action')
        <div class="invalid-feedback d-flex align-items-center mt-1">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            {{ $message }}
        </div>
    @enderror
</div>

<!-- Description -->
<div class="d-flex flex-column mb-5 fv-row position-relative">
    <label class="fs-5 fw-bold mb-2">Description (Optionnel)</label>
    <textarea class="form-control form-control-solid @error('description') is-invalid @enderror"
              rows="3"
              name="description"
              placeholder="Ajoutez une description">{{ old('description') }}</textarea>

    @error('description')
        <div class="invalid-feedback d-flex align-items-center mt-1">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            {{ $message }}
        </div>
    @enderror
</div>

                    </div>
                </div>

                <div class="modal-footer flex-center">
                    <button type="reset" class="btn btn-light me-3">Annuler</button>

                    <button type="submit" class="btn btn-primary">
                        <span class="indicator-label">Enregistrer</span>
                        <span class="indicator-progress">
                            Please wait...
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                        </span>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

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

                        <div class="col-md-12">
                            <label class="required fs-5 fw-bold mb-2">Date</label>
                            <input type="date" class="form-control form-control-solid" name="date" id="edit_date" />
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

            // Remplir champs
            document.getElementById('edit_nom').value = btn.dataset.nom ?? '';
            document.getElementById('edit_marque').value = btn.dataset.marque ?? '';
            document.getElementById('edit_type').value = btn.dataset.type ?? '';
            document.getElementById('edit_numero_serie').value = btn.dataset.numero_serie ?? '';
            document.getElementById('edit_date').value = btn.dataset.date ?? '';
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