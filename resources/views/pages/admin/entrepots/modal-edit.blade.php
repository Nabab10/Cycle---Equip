<div class="modal fade" id="entrepotEditModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered mw-500px">
        <div class="modal-content">
            <form id="entrepotEditForm" method="POST" action="">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                <div class="modal-header">
                    <h2>Modifier un entrepôt </h2>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary"
                        data-bs-dismiss="modal">✕</button>
                </div>
                <div class="modal-body py-10 px-lg-17">
                    <input type="hidden" id="edit_entrepot_id">
                    <div class="mb-5">
                        <label class="required fw-bold mb-2">Structure</label>
                        <select 
                        class="form-select form-select-solid" 
                        name="societe_id" 
                        id="edit_societe_id"
                        data-control="select2" 
                        data-placeholder="Sélectionnez une structure"
                    >
                        <option value=""></option>
                        @foreach($societes as $societe)
                            <option value="{{ $societe->id }}">{{ $societe->nom }}</option>
                        @endforeach
                    </select>
                    </div>
                    <div class="mb-5">
                        <label class="required fw-bold mb-2">Nom</label>
                        <input type="text" class="form-control form-control-solid" name="nom" id="edit_nom">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" type="button" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary" type="submit">Mettre a jour</button>
                </div>
            </form>
        </div>
    </div>
</div>

