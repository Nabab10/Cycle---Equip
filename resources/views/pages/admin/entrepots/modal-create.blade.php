<div class="modal fade" id="entrepotCreateModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered mw-450px">
        <div class="modal-content">
            <form id="entrepotCreateForm" method="POST" action="{{ route('admin.entrepots.store') }}">
                @csrf
                <div class="modal-header">
                    <h2>Ajouter un entrepôt</h2>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary"
                        data-bs-dismiss="modal">✕</button>
                </div>
                <div class="modal-body py-10 px-lg-17">
                    <div class="mb-5">
                        <label class="required fw-bold mb-2">Structure</label>
                        <select class="form-select form-select-solid" name="societe_id" data-control="select2" data-placeholder="Sélectionnez une structure">
                            <option value=""></option>
                            @foreach($societes as $societe)
                                <option value="{{ $societe->id }}">{{ $societe->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-5">
                        <label class="required fw-bold mb-2">Nom</label>
                        <input type="text" class="form-control form-control-solid" name="nom">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" type="button" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary" type="submit">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

