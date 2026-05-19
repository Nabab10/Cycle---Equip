<div class="modal fade" id="modalAddConsommable" tabindex="-1" aria-hidden="true" tabindex="-1" aria-hidden="true"
data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered mw-500px">
        <div class="modal-content">
            <form method="POST" action="{{ route('consommables.store') }}" id="consommableCreateForm">
                @csrf
                <div class="modal-header">
                    <h2>Ajouter un consommable</h2>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">✕</button>
                </div>
                <div class="modal-body py-10 px-lg-17">
                    <div class="mb-5">
                        <label class="required fw-bold mb-2">Nom</label>
                        <input type="text" class="form-control form-control-solid" name="nom">
                    </div>
                    <div class="mb-5">
                        <label class="fw-bold mb-2">Désignation</label>
                        <input type="text" class="form-control form-control-solid" name="unite">
                    </div>
                    <div class="md-5">
                            <label class="fw-bold mb-2">
                                Entrepôt<span class="text-danger">*</span>
                            </label>
                            <select name="entrepot" class="form-select form-select-solid" data-control="select2"
                                data-placeholder="Sélectionnez un entrepôt" data-allow-clear="true"
                                data-hide-search="false">
                                <option value=""></option>
                                @foreach($entrepots as $entrepot)
                                    <option value="{{ $entrepot->nom }}" data-societe-id="{{ $entrepot->societe_id }}" {{ old('entrepot') === $entrepot->nom ? 'selected' : '' }}>
                                        {{ $entrepot->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    <div class="mb-5">
                        <label class="required fw-bold mb-2">Quantite initiale</label>
                        <input type="number" step="0.01" min="0" class="form-control form-control-solid" name="stock_initial">
                    </div>
                    <div class="mb-5">
                        <label class="required fw-bold mb-2">Date d'enregistrement</label>
                        <input type="date" class="form-control form-control-solid" name="date_enregistrement" value="{{ now()->format('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>