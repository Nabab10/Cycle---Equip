 <!-- Modal Réinitialiser -->
 <div class="modal fade" id="modalResetPassword" tabindex="-1" aria-hidden="true" tabindex="-1" aria-hidden="true"
 data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered mw-450px">
        <div class="modal-content">
            <form id="resetPasswordForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h2>Réinitialiser le mot de passe</h2>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary"
                        data-bs-dismiss="modal">✕</button>
                </div>
                <div class="modal-body py-10 px-lg-17">
                    <p>Voulez-vous vraiment réinitialiser le mot de passe de <strong id="reset_user_name"></strong>
                        ?</p>
                </div>

                <div class="modal-footer flex-center">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-info" id="resetPasswordSubmitBtn">
                        <span class="indicator-label">Réinitialiser</span>
                        <span class="indicator-progress" style="display:none;">
                            Chargement...
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>