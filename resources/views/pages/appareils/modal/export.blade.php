<!-- MODAL EXPORT -->
<div class="modal fade" id="export_liste" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered mw-400px">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="fw-bold">Exporter la liste des appareils</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('appareils.export') }}">
                    @csrf
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="societe" value="{{ request('societe') }}">
                    <input type="hidden" name="status" value="{{ request('status') }}">
                    <input type="hidden" name="entrepot" value="{{ request('entrepot') }}">
                    <select name="format" class="form-select form-select-solid mb-3" data-control="select2"
                        data-placeholder="Sélectionner un format" data-hide-search="true" required>
                        <option></option>
                        <option value="excel">Excel</option>
                        <option value="pdf">PDF</option>
                    </select>

                    <div class="text-center">
                        <button type="submit" id="export_submit" class="btn btn-primary">
                            <span class="indicator-label">Exporter</span>
                            <span class="indicator-progress" style="display:none;">
                                Exportation...
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
