<div class="modal fade" id="modalAddMovement" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered mw-500px">
        <div class="modal-content">
            <form method="POST" action="{{ route('consommables.movement', $consommable) }}" id="movementForm">
                @csrf
                <div class="modal-header">
                    <h2>Ajouter un mouvement</h2>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">×</button>
                </div>
                <div class="modal-body py-10 px-lg-17">
                    <div class="mb-5">
                        <label class="required fw-bold mb-2">Type</label>
                        <select name="type" class="form-select form-select-solid" data-control="select2"
                            data-placeholder="Choisir un type" data-hide-search="true" >
                            <option value=""></option>
                            <option value="entree">Entrée</option>
                            <option value="sortie">Sortie</option>
                        </select>
                    </div>
                    <div class="mb-5">
                        <label class="required fw-bold mb-2">Quantité</label>
                        <input type="number" step="0.01" min="0.01" name="quantite" class="form-control form-control-solid" >
                    </div>
                    <div class="mb-5">
                        <label class="required fw-bold mb-2">Date</label>
                        <input type="date" name="date_mouvement" class="form-control form-control-solid" 
                            value="{{ now()->format('Y-m-d') }}" >
                    </div>
                    <div class="mb-5">
                        <label class="fw-bold mb-2">Motif</label>
                        <input type="text" name="motif" class="form-control form-control-solid">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary" id="movementSubmitBtn">
                        <span class="indicator-label">Enregistrer</span>
                        <span class="indicator-progress" style="display: none;">
                            Enregistrement... 
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
