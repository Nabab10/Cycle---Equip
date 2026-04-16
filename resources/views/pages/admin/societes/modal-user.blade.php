<div class="modal fade" id="kt_modal_new_user" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">

            <form id="userForm" class="form" method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <input type="hidden" name="societe_id" id="societe_id" value="{{ old('societe_id', session('societe_id', '')) }}">

                <div class="modal-header">
                    <h2>Ajouter un utilisateur</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">✕</div>
                </div>

                <div class="modal-body py-10 px-lg-17">

                    <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed mb-9 p-6">
                        <div class="fw-bold">
                            <h4 class="text-gray-900 fw-bolder" id="modalSocieteName">Structure</h4>
                            <div class="fs-6 text-gray-700">
                                Ajouter un utilisateur pour cette structure
                            </div>
                        </div>
                    </div>

                    <div class="row mb-5">
                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Nom</label>
                            <input type="text" name="nom" class="form-control form-control-solid @error('nom','userErrors') is-invalid @enderror" value="{{ old('nom') }}">
                            @error('nom','userErrors')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Prénoms</label>
                            <input type="text" name="prenom" class="form-control form-control-solid @error('prenom','userErrors') is-invalid @enderror" value="{{ old('prenom') }}">
                            @error('prenom','userErrors')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">E-mail</label>
                            <input type="email" name="email" class="form-control form-control-solid @error('email','userErrors') is-invalid @enderror" value="{{ old('email') }}">
                            @error('email','userErrors')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Poste</label>
                            <input type="text" name="poste" class="form-control form-control-solid @error('poste','userErrors') is-invalid @enderror" value="{{ old('poste') }}">
                            @error('poste','userErrors')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                </div>

                <div class="modal-footer flex-center">
                    <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" id="user_submit" class="btn btn-primary">
                        <span class="indicator-label">Ajouter</span>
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

{{-- Script pour injecter la société sélectionnée dans le modal --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('kt_modal_new_user');

    modal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        if(button) {
            const societeId = button.getAttribute('data-societe-id');
            const societeNom = button.getAttribute('data-societe-nom');
            if(societeId) {
                modal.querySelector('#societe_id').value = societeId;
                modal.querySelector('#modalSocieteName').textContent = societeNom;
            }
        }
    });
});
</script>

{{-- Ouvrir automatiquement le modal si erreurs --}}
@if(session()->has('errors') && $errors->userErrors->any())
<script>
    window.addEventListener('DOMContentLoaded', () => {
        const modalEl = document.getElementById('kt_modal_new_user');
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    });
</script>
@endif

{{-- Afficher toast succès et fermer le modal --}}
@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', () => {
    showCustomToast("{{ session('success') }}", "success");

    const modalEl = document.getElementById('kt_modal_new_user');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.hide();
});
</script>
@endif