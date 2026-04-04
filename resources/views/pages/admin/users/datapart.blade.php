<!--begin::Table-->
										<div id="kt_table_users_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer"><div class="table-responsive"><table class="table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer" id="kt_table_users">
											<!--begin::Table head-->
											<thead>
												<!--begin::Table row-->
												<tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 225.008px;">Nom</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="Role: activate to sort column ascending" style="width: 125px;">Prenoms</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="Last login: activate to sort column ascending" style="width: 125px;">Email</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="Last login: activate to sort column ascending" style="width: 125px;">Poste</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="Last login: activate to sort column ascending" style="width: 125px;">Société</th>
                                                    <th class="text-end min-w-100px sorting_disabled" rowspan="1" colspan="1" aria-label="Actions" style="width: 100px;">Actions</th></tr>
												<!--end::Table row-->
											</thead>
											<!--end::Table head-->
											<!--begin::Table body-->
											<tbody id="appareilsTableBody" class="text-gray-600 fw-bold">
    @foreach($users as $user)
    <tr>
        <td>{{ $user->nom }}</td>
        <td>{{ $user->prenom }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->poste ?? '-' }}</td>
        <td>{{ $user->societe->nom }}</td>
        <td class="text-end">
            <!-- Bouton Actions -->
            <a href="#" class="btn btn-light btn-active-light-primary btn-sm" 
               data-kt-menu-trigger="click" 
               data-kt-menu-placement="bottom-end">
                Actions
                <span class="svg-icon svg-icon-5 m-0">
                    <!-- tu peux mettre un petit icône ici -->
                </span>
            </a>

            <!-- Menu déroulant -->
            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-150px py-4" data-kt-menu="true">
                
                <!-- Réinitialiser mot de passe -->
                <div class="menu-item px-3">
                    <a class="menu-link px-3" 
                       data-bs-toggle="modal" 
                       data-bs-target="#modalResetPassword"
                       data-id="{{ $user->id }}"
                       data-nom="{{ $user->nom }}">
                       Réinitialiser
                    </a>
                </div>

                <!-- Modifier -->
                <div class="menu-item px-3">
                    <a class="menu-link px-3" 
                       data-bs-toggle="modal" 
                       data-bs-target="#modalEditUser"
                       data-id="{{ $user->id }}"
                       data-nom="{{ $user->nom }}"
                       data-prenom="{{ $user->prenom }}"
                       data-email="{{ $user->email }}"
                       data-poste="{{ $user->poste }}">
                       Modifier
                    </a>
                </div>

                <!-- Supprimer -->
                <div class="menu-item px-3">
                    <a class="menu-link px-3" 
                       data-bs-toggle="modal" 
                       data-bs-target="#modalDeleteUser"
                       data-id="{{ $user->id }}"
                       data-nom="{{ $user->nom }}">
                       Supprimer
                    </a>
                </div>

            </div>
        </td>
    </tr>
    @endforeach
</tbody>
											<!--end::Table body-->
										</table></div>


                    
                                <!--end::Table-->


<!-- Modal Modifier Utilisateur -->
<div class="modal fade" id="modalEditUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">
            <form id="editUserForm" method="POST">
                @csrf
                @method('PUT')

                <!-- Header -->
                <div class="modal-header">
                    <h2>Modifier l'utilisateur</h2>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">✕</button>
                </div>

                <!-- Body -->
                <div class="modal-body py-10 px-lg-17">
                    <!-- ID caché -->
                    <input type="hidden" name="id" id="edit_user_id">

                    <!-- Nom -->
                    <div class="mb-5">
                        <label class="fw-bold mb-2">Nom</label>
                        <input type="text" name="nom" id="edit_user_nom" class="form-control form-control-solid" required>
                    </div>

                    <!-- Prénoms -->
                    <div class="mb-5">
                        <label class="fw-bold mb-2">Prénoms</label>
                        <input type="text" name="prenom" id="edit_user_prenom" class="form-control form-control-solid" required>
                    </div>

                    <!-- Email -->
                    <div class="mb-5">
                        <label class="fw-bold mb-2">E-mail</label>
                        <input type="email" name="email" id="edit_user_email" class="form-control form-control-solid" required>
                    </div>

                    <!-- Poste -->
                    <div class="mb-5">
                        <label class="fw-bold mb-2">Poste</label>
                        <input type="text" name="poste" id="edit_user_poste" class="form-control form-control-solid" required>
                    </div>

                    <!-- Société (optionnel si tu veux modifier) -->
                    <div class="mb-5">
                        <label class="fw-bold mb-2">Société</label>
                        <select name="societe_id" id="edit_user_societe" class="form-select form-select-solid">
                            @foreach(\App\Models\Societe::all() as $societe)
                                <option value="{{ $societe->id }}">{{ $societe->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer flex-center">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Modifier</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Supprimer -->
<div class="modal fade" id="modalDeleteUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-450px">
        <div class="modal-content">
            <form id="deleteUserForm" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-header">
                    <h2>Confirmer la suppression</h2>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">✕</button>
                </div>

                <div class="modal-body py-10 px-lg-17">
                    <p>Voulez-vous vraiment supprimer l'utilisateur <strong id="delete_user_name"></strong> ?</p>
                </div>

                <div class="modal-footer flex-center">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Réinitialiser -->
<div class="modal fade" id="modalResetPassword" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-450px">
        <div class="modal-content">
            <form id="resetPasswordForm" method="POST">
                @csrf

                <div class="modal-header">
                    <h2>Réinitialiser le mot de passe</h2>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">✕</button>
                </div>

                <div class="modal-body py-10 px-lg-17">
                    <p>Voulez-vous vraiment réinitialiser le mot de passe de <strong id="reset_user_name"></strong> ?</p>
                </div>

                <div class="modal-footer flex-center">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-info">Réinitialiser</button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {

    // Modifier utilisateur
    const editModal = document.getElementById('modalEditUser');
    editModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const nom = button.getAttribute('data-nom');
        const prenom = button.getAttribute('data-prenom');
        const email = button.getAttribute('data-email');
        const poste = button.getAttribute('data-poste');

        document.getElementById('edit_user_id').value = id;
        document.getElementById('edit_user_nom').value = nom;
        document.getElementById('edit_user_prenom').value = prenom;
        document.getElementById('edit_user_email').value = email;
        document.getElementById('edit_user_poste').value = poste;

        document.getElementById('editUserForm').action = '/users/' + id;
    });

    // Supprimer utilisateur
    const deleteModal = document.getElementById('modalDeleteUser');
    deleteModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const nom = button.getAttribute('data-nom');

        document.getElementById('delete_user_name').textContent = nom;
        document.getElementById('deleteUserForm').action = '/users/' + id;
    });

    // Réinitialiser mot de passe
    const resetModal = document.getElementById('modalResetPassword');
    resetModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const nom = button.getAttribute('data-nom');

        document.getElementById('reset_user_name').textContent = nom;
        document.getElementById('resetPasswordForm').action = '/users/' + id + '/reset-password';
    });

});
</script>