<!-- Modal Modifier Utilisateur -->
<div class="modal fade" id="modalEditUser" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered mw-450px">
        <div class="modal-content">
            <form id="editUserForm" method="POST" action="">
                @csrf
                <!-- Header -->
                <div class="modal-header">
                    <h2>Modifier l'utilisateur</h2>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary"
                        data-bs-dismiss="modal">✕</button>
                </div>

                <!-- Body -->
                <div class="modal-body py-10 px-lg-17">
                    <input type="hidden" name="id" id="edit_user_id">
                    <div class="mb-5">
                        <label class="fw-bold mb-2">Nom</label>
                        <input type="text" name="nom" id="edit_user_nom" class="form-control form-control-solid">
                    </div>
                    <!-- Prénoms -->
                    <div class="mb-5">
                        <label class="fw-bold mb-2">Prénoms</label>
                        <input type="text" name="prenom" id="edit_user_prenom" class="form-control form-control-solid">
                    </div>

                    <!-- Email -->
                    <div class="mb-5">
                        <label class="fw-bold mb-2">E-mail</label>
                        <input type="email" name="email" id="edit_user_email" class="form-control form-control-solid">
                    </div>

                    <!-- Poste -->
                    <div class="mb-5">
                        <label class="fw-bold mb-2">Poste</label>
                        <input type="text" name="poste" id="edit_user_poste" class="form-control form-control-solid">
                    </div>
                    <div class="mb-5">
                        <label class="fw-bold mb-2">Structure</label>
                        <select name="societe_id" id="edit_user_societe"
                            class="form-select form-select-solid fw-bolder @error('societe_id') is-invalid @enderror"
                            data-kt-select2="true" data-placeholder="Sélectionnez une société" data-allow-clear="true"
                            data-hide-search="false">
                            <option value="">Sélectionnez une société</option>
                            @foreach($societes as $societe)
                                <option value="{{ $societe->id }}">{{ $societe->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-5">
                        <label class="fw-bold mb-2 required">Rôle</label>
                    
                        <select 
                            name="role" 
                            id="edit_user_role" 
                            class="form-select form-select-solid fw-bolder"
                            data-control="select2"
                            data-placeholder="Sélectionnez un rôle"
                            data-hide-search="true"
                        >
                            <option></option>
                    
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}">
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <!-- Footer -->
                <div class="modal-footer flex-center">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" id="edit_user_submit" class="btn btn-primary">
                        <span class="indicator-label">Modifier</span>
                        <span class="indicator-progress" style="display:none;">
                            Chargement...
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>