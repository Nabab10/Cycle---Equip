<div class="modal fade" id="kt_modal_new_user" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered mw-500px">
        <div class="modal-content">
            <form id="userForm" class="form" method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <div class="modal-header">
                    <h2>Ajouter un utilisateur</h2>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal"
                        aria-label="Fermer">x</button>
                </div>
                <div class="modal-body py-10 px-lg-17">
                    <div class="row mb-5">
                        <div class="col-md-6">
                            <label class="fw-bold mb-2 required">Nom</label>
                            <input type="text" name="nom"
                                class="form-control form-control-solid @error('nom', 'userErrors') is-invalid @enderror"
                                value="{{ old('nom') }}">
                            @error('nom', 'userErrors')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2 required">Prenoms</label>
                            <input type="text" name="prenom"
                                class="form-control form-control-solid @error('prenom', 'userErrors') is-invalid @enderror"
                                value="{{ old('prenom') }}">
                            @error('prenom', 'userErrors')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2 required">E-mail</label>
                            <input type="email" name="email"
                                class="form-control form-control-solid @error('email', 'userErrors') is-invalid @enderror"
                                value="{{ old('email') }}">
                            @error('email', 'userErrors')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Poste</label>
                            <input type="text" name="poste"
                                class="form-control form-control-solid @error('poste', 'userErrors') is-invalid @enderror"
                                value="{{ old('poste') }}">
                            @error('poste', 'userErrors')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12 mb-5">
                            <label class="fw-bold mb-2 required">Structure</label>
                            <select name="societe_id"
                                class="form-select form-select-solid fw-bolder @error('societe_id') is-invalid @enderror"
                                data-kt-select2="true" data-placeholder="Selectionnez une structure"
                                data-allow-clear="true" data-hide-search="false">
                                <option value="">Selectionnez une structure</option>
                                @foreach($societes as $societe)
                                    <option value="{{ $societe->id }}" {{ (string) old('societe_id') === (string) $societe->id ? 'selected' : '' }}>
                                        {{ $societe->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('societe_id')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12 mb-5">
                            <label class="fw-bold mb-2 required">Roles</label>
                            <select
                                name="roles[]"
                                id="user_roles"
                                class="form-select form-select-solid fw-bolder"
                                data-control="select2"
                                data-placeholder="Selectionnez un ou plusieurs roles"
                                data-allow-clear="true"
                                data-close-on-select="false"
                                data-hide-search="false"
                                multiple
                            >
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ in_array($role->name, old('roles', []), true) ? 'selected' : '' }}>
                                        {{ ucfirst($role->name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer flex-center">
                    <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" id="user_submit" class="btn btn-primary">
                        <span class="indicator-label">Ajouter</span>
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
