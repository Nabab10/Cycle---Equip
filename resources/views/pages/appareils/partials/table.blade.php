<!--begin::Table-->
							
<div id="kt_table_users_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer"><div class="table-responsive"><table class="table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer" id="kt_table_users">
											<!--begin::Table head-->
											<thead>
												<!--begin::Table row-->
												<tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 225.008px;">Nom</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="Role: activate to sort column ascending" style="width: 125px;">Marque</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="Last login: activate to sort column ascending" style="width: 125px;">Type</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="Two-step: activate to sort column ascending" style="width: 125px;">Serie</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="Joined Date: activate to sort column ascending" style="width: 125px;">Domaine de mesure</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 225.008px;">Code de l'équipement</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 225.008px;">Designation</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 225.008px;">Plage de mesure</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 225.008px;">Fournisseur</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 225.008px;">Bon de commande</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 225.008px;">Laboratoire</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 225.008px;">Numero de certificat</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 225.008px;">Date de certificat</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 225.008px;">Perodicité</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 225.008px;">Date de reception</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 225.008px;">Date de mise en service</th>
                                                    @if(auth()->user()->hasRole('tout'))<th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 225.008px;">Société</th>@endif
                                                    <th class="text-end min-w-100px sorting_disabled" rowspan="1" colspan="1" aria-label="Actions" style="width: 100px;">Actions</th></tr>
												<!--end::Table row-->
											</thead>
											<!--end::Table head-->
											<!--begin::Table body-->
											<tbody id="appareilsTableBody" class="text-gray-600 fw-bold">
												
											 @forelse($appareils->where('statut', 1) as $appareil)
											<tr class="odd">
													
													<!--begin::User=-->
													<td>{{ $appareil->nom }}</td>
                                                    <td>{{ $appareil->marque ?? '-' }}</td>
                                                    <td>{{ $appareil->type ?? '-' }}</td>
                                                    <td>{{ $appareil->numero_serie ?? '-' }}</td>
                                                    <td>{{ $appareil->domaine_mesure ?? '-' }}</td>
                                                    <td>{{ $appareil->code_equipement ?? '-' }}</td>
                                                    <td>{{ $appareil->designation ?? '-' }}</td>
                                                    <td>{{ $appareil->plage_mesure ?? '-' }}</td>
                                                    <td>{{ $appareil->fournisseur ?? '-' }}</td>
                                                    <td>{{ $appareil->bon_commande ?? '-' }}</td>
                                                    <td>{{ $appareil->laboratoire ?? '-' }}</td>
                                                    <td>{{ $appareil->certificat_numero ?? '-' }}</td>
                                                    <td>{{ $appareil->date_certificat ?? '-' }}</td>
                                                    <td>{{ $appareil->periodicite ?? '-' }}</td>
                                                    <td>{{ $appareil->date_reception ?? '-' }}</td>
                                                    <td>{{ $appareil->date_mise_service ?? '-' }}</td>

                                                    @if(auth()->user()->hasRole('tout'))
                                                        <td>{{ $appareil->societe->nom ?? '-' }}</td>
                                                    @endif
													
													
													<!--begin::Joined-->
													<!--begin::Action=-->
													<td class="text-end">
														<a href="#"
                                                        class="btn btn-light btn-active-light-primary btn-sm d-flex align-items-center gap-2"
                                                        data-kt-menu-trigger="click"
                                                        data-kt-menu-placement="bottom-end">

                                                            Actions

                                                            <span class="svg-icon svg-icon-5 m-0">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                                    <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="black"/>
                                                                </svg>
                                                            </span>
                                                        </a>
														<!--begin::Menu-->
														<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4{{ $appareil->id }}" data-kt-menu="true">
															<!--begin::Menu item-->
															<div class="menu-item px-3">
																<a href="{{ route('fiche.show', $appareil->id) }}">Voir la fiche technique</a>
															</div>
															<!--end::Menu item-->
															<!--begin::Menu item-->
                                                             @if(!auth()->user()->hasRole('tout'))
															<div class="menu-item px-3">
																<a data-bs-toggle="modal" data-bs-target="#kt_modal_create_api_key" data-appareil-id="{{ $appareil->id }}" class="menu-link px-3" data-kt-users-table-filter="delete_row">Ajouter une action</a>
															</div>
                                                            <div class="menu-item px-3">
																<a href="#" class="dropdown-item open-edit-modal"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#kt_modal_edit_address"
                                                                data-id="{{ $appareil->id }}"
                                                                data-nom="{{ $appareil->nom }}"
                                                                data-marque="{{ $appareil->marque }}"
                                                                data-type="{{ $appareil->type }}"
                                                                data-fournisseur="{{ $appareil->fournisseur }}"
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
                                                                data-date_mise_service="{{ $appareil->date_mise_service }}" class="menu-link px-3" data-kt-users-table-filter="delete_row">Modifier</a>
															</div>
                                                            <div class="menu-item px-3">
                                                                <a href="#" class="menu-link px-3 open-delete-modal" data-id="{{ $appareil->id }}">Supprimer</a>
                                                            </div>
															<!--end::Menu item-->
                                                            @endif
														</div>
														<!--end::Menu-->
													</td>
													<!--end::Action=-->
												</tr><tr class="even">
													@empty
                                                <tr>
                                                    <td colspan="16" class="text-center">Aucun appareil trouvé</td>
                                                </tr>
                                            @endforelse
					                        </tbody>
											<!--end::Table body-->
										</table></div>
										<!--end::Table-->


<!-- ================= TON MODAL ORIGINAL (INCHANGÉ) ================= -->
@include('pages.appareils.partials.modal-action')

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
    const appareilsBaseUrl = @json(url('/appareils'));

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
            form.action = appareilsBaseUrl + '/' + btn.dataset.id;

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
document.getElementById('edit_fournisseur').value = btn.dataset.fournisseur ?? '';
document.getElementById('edit_date_reception').value = btn.dataset.date_reception ?? '';
document.getElementById('edit_date_mise_service').value = btn.dataset.date_mise_service ?? '';
            
        }
    });

    // === MODAL DELETE ===
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.open-delete-modal');
        if (btn) {
            const form = document.getElementById('deleteForm');
            form.action = appareilsBaseUrl + '/' + btn.dataset.id;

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