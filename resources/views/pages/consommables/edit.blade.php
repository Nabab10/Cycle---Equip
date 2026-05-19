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
                        <input type="text" class="form-control form-control-solid" name="nom" id="edit_nom">
                    </div>
                    <div class="mb-5">
                        <label class="fw-bold mb-2">Unite</label>
                        <input type="text" class="form-control form-control-solid" name="unite" id="edit_unite">
                    </div>
                    <div class="mb-5">
                    <label class="fw-bold mb-2">
                        Entrepôt<span class="text-danger">*</span>
                    </label>

                    <select
                        name="entrepot"
                        id="edit_entrepot"
                        class="form-select form-select-solid"
                        data-control="select2"
                        data-placeholder="Sélectionnez un entrepôt"
                        data-allow-clear="true"
                        data-hide-search="false"
                    >
                        <option value=""></option>

                        @foreach($entrepots as $entrepot)
                            <option
                                value="{{ $entrepot->nom }}"
                                data-societe-id="{{ $entrepot->societe_id }}"
                            >
                                {{ $entrepot->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                    <div class="mb-5">
                        <label class="required fw-bold mb-2">Date d'enregistrement</label>
                        <input type="date" class="form-control form-control-solid" name="date_enregistrement" id="edit_date_enregistrement">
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