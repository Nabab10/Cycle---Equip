<div class="modal fade" id="restoreModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered mw-400px">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmation</h5>
                <button type="button" class="btn btn-sm btn-icon" data-bs-dismiss="modal">
                    ✕
                </button>
            </div>

            <div class="modal-body text-center">
                <p class="mb-0">Voulez-vous vraiment désarchiver cet appareil ?</p>
            </div>

            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    Annuler
                </button>

                <form id="restoreForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-success" type="submit">
                        <span class="indicator-label">Oui, désarchiver</span>
                        <span class="indicator-progress" style="display:none;">
                            Chargement...
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
