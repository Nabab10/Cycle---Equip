<div class="modal fade" id="kt_modal_edit_societe" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered mw-450px">
        <div class="modal-content">
            <form method="POST" id="editSocieteForm" action="" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-header">
                    <h2>Modifier une société</h2>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        ✕
                    </button>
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
                    <div class="mb-5">
                        <label class="fw-bold mb-2">Logo actuel</label>
                        <div id="edit_logo_preview" class="mb-3 text-muted">Pas de logo</div>
                    </div>
                    <div class="mb-5">
                        <label class="fw-bold mb-2">Nouveau logo (optionnel)</label>
                        <input type="file" name="logo" id="edit_logo" accept="image/*"
                            class="form-control form-control-solid">
                            <span class="text-muted fs-8 mt-1 d-block">
                                Formats acceptés : JPG, JPEG, PNG, SVG - Taille max : 2 Mo
                            </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" id="societe_submit" class="btn btn-primary">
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