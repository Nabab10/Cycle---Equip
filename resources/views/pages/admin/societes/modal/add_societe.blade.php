<div class="modal fade" id="kt_modal_new_societe" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered mw-450px">
        <div class="modal-content">
            <form id="societeForm" class="form" method="POST" action="{{ route('admin.societes.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h2>Ajouter une structure</h2>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal"
                        aria-label="Fermer">✕</button>
                </div>
                <div class="modal-body py-10 px-lg-17">
                    <div class="row mb-5">
                        <div class="mb-5 fv-row position-relative">
                            <label class="required fs-5 fw-bold mb-2">Nom de la structure</label>
                            <input type="text" name="nom" value="{{ old('nom') }}"
                                class="form-control form-control-solid @error('nom', 'societeErrors') is-invalid @enderror">
                        </div>

                        <div class="mb-5 fv-row position-relative">
                            <label class="required fs-5 fw-bold mb-2">Adresse</label>
                            <input type="text" name="adresse" value="{{ old('adresse') }}"
                                class="form-control form-control-solid @error('adresse', 'societeErrors') is-invalid @enderror">
                        </div>

                        <div class="mb-5 fv-row position-relative">
                            <label class="required fs-5 fw-bold mb-2">Téléphone</label>

                            <input type="number" name="telephone" value="{{ old('telephone') }}"
                                class="form-control form-control-solid @error('telephone', 'societeErrors') is-invalid @enderror"
                                min="0" step="1" placeholder="Entrez un numéro valide">

                            @error('telephone', 'societeErrors')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-5 fv-row position-relative">
                            <label class="fs-5 fw-bold mb-2">Logo</label>
                            <input type="file" name="logo"    accept=".jpg,.jpeg,.png,.svg"
                                class="form-control form-control-solid @error('logo', 'societeErrors') is-invalid @enderror">
                            <span class="text-muted fs-8 mt-1 d-block">
                                Formats acceptés : JPG, JPEG, PNG, SVG - Taille max : 2 Mo
                            </span>
                            @error('logo', 'societeErrors')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer flex-center">
                    <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" id="societe_submit" class="btn btn-primary">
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