  <!-- MODAL EXPORT -->
  <div class="modal fade" id="export_liste" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-500px">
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

                    <select name="format" class="form-select form-select-solid mb-5" required>
                        <option value="">Sélectionner un format</option>
                        <option value="excel">Excel</option>
                        <option value="pdf">PDF</option>
                    </select>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">Exporter</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>