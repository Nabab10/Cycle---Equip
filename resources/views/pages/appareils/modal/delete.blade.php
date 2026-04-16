<div class="modal fade" id="deleteModal"  tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered mw-400px">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Confirmation</h5>
                <button type="button" class="btn btn-sm btn-icon" data-bs-dismiss="modal">
                    ✕
                </button>
            </div>

            <div class="modal-body text-center">
                <p class="mb-0">Voulez-vous vraiment archiver cet appareil ?</p>
            </div>

            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    Annuler
                </button>

                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger" type="submit">
                        <span class="indicator-label">Oui, archiver</span>
                        <span class="indicator-progress" style="display:none;">
                            Chargement...
                        </span>
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>