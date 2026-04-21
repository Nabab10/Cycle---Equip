<div class="modal fade" id="modalEditConsommable" tabindex="-1" aria-hidden="true" tabindex="-1" aria-hidden="true"
data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered mw-500px">
        <div class="modal-content">
            <form method="POST" action="" id="consommableEditForm">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                <div class="modal-header">
                    <h2>Modifier consommable</h2>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">✕</button>
                </div>
                <div class="modal-body py-10 px-lg-17">
                    <div class="mb-5">
                        <label class="required fw-bold mb-2">Nom</label>
                        <input type="text" class="form-control form-control-solid" name="nom" id="edit_nom" required>
                    </div>
                    <div class="mb-5">
                        <label class="fw-bold mb-2">Unite</label>
                        <input type="text" class="form-control form-control-solid" name="unite" id="edit_unite">
                    </div>
                    <div class="mb-5">
                        <label class="required fw-bold mb-2">Date d'enregistrement</label>
                        <input type="date" class="form-control form-control-solid" name="date_enregistrement" id="edit_date_enregistrement" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Mettre a jour</button>
                </div>
            </form>
        </div>
    </div>
</div>