<!--begin::Table-->
										<div id="kt_table_users_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer"><div class="table-responsive"><table class="table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer" id="kt_table_users">
											<!--begin::Table head-->
											<thead>
												<!--begin::Table row-->
												<tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0"><th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 225.008px;">Nom de la société</th><th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="Role: activate to sort column ascending" style="width: 125px;">Adresse</th><th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="Last login: activate to sort column ascending" style="width: 125px;">Telephone</th><th class="text-end min-w-100px sorting_disabled" rowspan="1" colspan="1" aria-label="Actions" style="width: 100px;">Actions</th></tr>
												<!--end::Table row-->
											</thead>
											<!--end::Table head-->
											<!--begin::Table body-->
											<tbody id="appareilsTableBody" class="text-gray-600 fw-bold">
												
											 @forelse ($societes as $societe)
											<tr class="odd">
													
													<!--begin::User=-->
													<td>{{ $societe->nom }}</td>
                                                    <td>{{ $societe->adresse }}</td>
                                                    <td>{{ $societe->telephone }}</td>

													<!--begin::Joined-->
													<!--begin::Action=-->
													<td class="text-end">
														<a href="#" class="btn btn-light btn-active-light-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
														<!--begin::Svg Icon | path: icons/duotune/arrows/arr072.svg-->
														<span class="svg-icon svg-icon-5 m-0">
															<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
																<path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="black"></path>
															</svg>
														</span>
														<!--end::Svg Icon--></a>
														<!--begin::Menu-->
														<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4" data-kt-menu="true">
															<!--begin::Menu item-->
															<div class="menu-item px-3">
																<a href="{{ route('pages.admin.detailsociete', ['id' => $societe->id]) }}">Details</a>
															</div>
															<!--end::Menu item-->
															<!--begin::Menu item-->
                                                             
															<div class="menu-item px-3">
																<a data-bs-toggle="modal" data-bs-target="#kt_modal_new_user"
                                                                    data-societe-id="{{ $societe->id }}"
                                                                    data-societe-nom="{{ $societe->nom }}" class="menu-link px-3" data-kt-users-table-filter="delete_row">Ajouter un utilisateur</a>
															</div>
                                                            <div class="menu-item px-3">
																<a href="#" class="dropdown-item open-edit-modal"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#kt_modal_edit_societe"
                                                                data-id="{{ $societe->id }}"
                                                                data-nom="{{ $societe->nom }}"
                                                                data-adresse="{{ $societe->adresse }}"
                                                                data-telephone="{{ $societe->telephone }}" class="menu-link px-3" data-kt-users-table-filter="delete_row">Modifier</a>
															</div>
															<!--end::Menu item-->
                                                        
														</div>
														<!--end::Menu-->
													</td>
													<!--end::Action=-->
												</tr><tr class="even">
													@empty
        <tr>
            <td colspan="4" class="text-center text-muted">
                Aucune société enregistrée
            </td>
        </tr>
    @endforelse
					                        </tbody>
											<!--end::Table body-->
										</table></div>
										<!--end::Table-->
<div class="modal fade" id="kt_modal_edit_societe" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">

            <form method="POST" id="editSocieteForm">
                @csrf
                @method('PUT')

                <input type="hidden" name="id" id="edit_id">

                <div class="modal-header">
                    <h2>Modifier une société</h2>
                    <div class="btn btn-sm btn-icon" data-bs-dismiss="modal">✕</div>
                </div>

                <div class="modal-body py-10 px-lg-17">

                    <div class="mb-5">
                        <label class="fw-bold mb-2">Nom</label>
                        <input type="text" name="nom" id="edit_nom" class="form-control form-control-solid">
                    </div>

                    <div class="mb-5">
                        <label class="fw-bold mb-2">Adresse</label>
                        <input type="text" name="adresse" id="edit_adresse" class="form-control form-control-solid">
                    </div>

                    <div class="mb-5">
                        <label class="fw-bold mb-2">Téléphone</label>
                        <input type="text" name="telephone" id="edit_telephone" class="form-control form-control-solid">
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Modifier</button>
                </div>

            </form>

        </div>
    </div>
</div>


<!-- ================= TON MODAL ORIGINAL (INCHANGÉ) ================= -->
@include('pages.admin.modaluser')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('kt_modal_edit_societe');

    modal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const id = button.getAttribute('data-id');
        const nom = button.getAttribute('data-nom');
        const adresse = button.getAttribute('data-adresse');
        const telephone = button.getAttribute('data-telephone');

        // Injecter dans le formulaire
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_nom').value = nom;
        document.getElementById('edit_adresse').value = adresse;
        document.getElementById('edit_telephone').value = telephone;

        // Mettre la bonne route dynamique
        const form = document.getElementById('editSocieteForm');
        form.action = "/societes/" + id; // adapte selon ta route
    });

});
</script>