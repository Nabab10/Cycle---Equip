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

    <tbody>
        @forelse($appareils as $appareil)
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
                    <div class="d-inline-block" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">

                        <button class="btn btn-light btn-sm">
                            Actions
                        </button>

                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-175px py-4"
     data-kt-menu="true">

    <div class="menu-item px-3">
        <a href="" class="menu-link px-3">

            <span class="menu-icon me-2">
                <i class="bi bi-eye fs-5 text-info"></i>
            </span>
            Voir la fiche technique
        </a>
    </div>
    
@if(!auth()->user()->hasRole('tout'))
    <!-- AJOUTER SESSION -->
    <div class="menu-item px-3">
        <a href="#"
           class="menu-link px-3 open-session-modal"
           data-bs-toggle="modal"
           data-bs-target="#kt_modal_create_api_key"
           data-appareil-id="{{ $appareil->id }}">

            <span class="menu-icon me-2">
                <i class="bi bi-plus-circle fs-5 text-primary"></i>
            </span>
            Ajouter session
        </a>
    </div>
    <!-- MODIFIER -->
    <div class="menu-item px-3">
        <a href="#"
   class="menu-link px-3 open-edit-modal"
   data-bs-toggle="modal"
   data-bs-target="#kt_modal_edit_address"
   data-id="{{ $appareil->id }}"
   data-nom="{{ $appareil->nom }}"
   data-marque="{{ $appareil->marque }}"
   data-type="{{ $appareil->type }}"
   data-numero_serie="{{ $appareil->numero_serie }}"
   data-date="{{ $appareil->date }}">

    <span class="menu-icon me-2">
        <i class="bi bi-pencil-square fs-5 text-warning"></i>
    </span>
    Modifier
</a>
    </div>

   <!-- SUPPRIMER -->
<div class="menu-item px-3">
    <button type="button"
        class="menu-link px-3 text-danger border-0 bg-transparent w-100 text-start open-delete-modal"
        data-id="{{ $appareil->id }}">

        <span class="menu-icon me-2">
            <i class="bi bi-trash fs-5 text-danger"></i>
        </span>
        Supprimer
    </button>
</div>
@endif

</div>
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
                <input type="hidden" name="appareil_id" id="appareil_id">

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
                        <div class="d-flex flex-column mb-10 fv-row">
                            <label class="required fs-5 fw-bold mb-2">Category</label>

                            <select name="categorie"
                                    id="categorie"
                                    data-control="select2"
                                    class="form-select form-select-solid">

                                <option value="">Selectionnez une action</option>
                                <option value="reparation">Réparation</option>
                                <option value="visite">Visite technique</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>

                        <!-- Autres -->
                       <div class="mb-5 fv-row" id="autre_container" style="display:none;">
                            <label class="fs-5 fw-bold mb-2">Préciser</label>

                            <input type="text" class="form-control form-control-solid" name="autre">
                        </div>
                        <div class="mb-5 fv-row">
                            <label class="required fs-5 fw-bold mb-2">Date de l'action</label>

                            <input type="date" class="form-control form-control-solid" name="date_action">
                        </div>
                        <div class="d-flex flex-column mb-5 fv-row">
						    <label class="required fs-5 fw-bold mb-2">Description (Optionnel)</label>
							<textarea class="form-control form-control-solid" rows="3" name="description" placeholder="Ajoutez une description"></textarea>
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
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.open-session-modal');
    if (btn) {
        const appareilId = btn.getAttribute('data-appareil-id');
        document.getElementById('appareil_id').value = appareilId;
    }
});

// Gestion du select avec Select2
document.addEventListener('DOMContentLoaded', function () {
    const categorie = document.getElementById('categorie');
    const autreContainer = document.getElementById('autre_container');

    // événement Select2
    $(categorie).on('select2:select', function (e) {
        if (this.value === 'autre') {
            autreContainer.style.display = 'block';
        } else {
            autreContainer.style.display = 'none';
        }
    });
});

document.addEventListener('click', function(e) {
    const btn = e.target.closest('.open-edit-modal');

    if (btn) {
        const form = document.getElementById('kt_modal_edit_address_form');

        // action du form
        form.action = '/appareils/' + btn.dataset.id;

        // remplir les champs
        document.getElementById('edit_nom').value = btn.dataset.nom ?? '';
        document.getElementById('edit_marque').value = btn.dataset.marque ?? '';
        document.getElementById('edit_type').value = btn.dataset.type ?? '';
        document.getElementById('edit_numero_serie').value = btn.dataset.numero_serie ?? '';
        document.getElementById('edit_date').value = btn.dataset.date ?? '';
    }
});

document.addEventListener('click', function(e) {
    const btn = e.target.closest('.open-delete-modal');

    if (btn) {
        const id = btn.dataset.id;

        // définir l'action du form
        const form = document.getElementById('deleteForm');
        form.action = '/appareils/' + id;

        // ouvrir le modal
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();
    }
});
</script>