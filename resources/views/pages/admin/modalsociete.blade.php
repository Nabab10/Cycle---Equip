<div class="modal fade" id="kt_modal_new_societe" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">

            <form id="appareilForm" class="form" method="POST" action="{{ route('societes.store') }}">
                 @csrf

                <div class="modal-header">
                    <h2>Ajouter une société</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">✕</div>
                </div>

                

                <div class="modal-body py-10 px-lg-17">

                    <div class="row mb-5">

                        <div class="mb-5 fv-row position-relative">
                            <label class="required fs-5 fw-bold mb-2">Nom de la société</label>

                            <input type="text" name="nom" value="{{ old('nom') }}" 
       class="form-control form-control-solid @error('nom', 'societeErrors') is-invalid @enderror">
@error('nom', 'societeErrors')
    <div class="text-danger mt-2">{{ $message }}</div>
@enderror
                        </div>

                        <div class="mb-5 fv-row position-relative">
                            <label class="required fs-5 fw-bold mb-2">Adresse</label>

                            <input type="text" name="adresse" value="{{ old('adresse') }}" 
       class="form-control form-control-solid @error('adresse', 'societeErrors') is-invalid @enderror">
@error('adresse', 'societeErrors')
    <div class="text-danger mt-2">{{ $message }}</div>
@enderror
                        </div>

                        <div class="mb-5 fv-row position-relative">
                            <label class="required fs-5 fw-bold mb-2">Telephone</label>

                            <input type="text" name="telephone" value="{{ old('telephone') }}" 
       class="form-control form-control-solid @error('telephone', 'societeErrors') is-invalid @enderror">
@error('telephone', 'societeErrors')
    <div class="text-danger mt-2">{{ $message }}</div>
@enderror
                        </div>

                        

                    </div>

                </div>

                <div class="modal-footer flex-center">
                    <button type="reset" class="btn btn-light me-3">Annuler</button>
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                </div>

            </form>

        </div>
    </div>
</div>
@if ($errors->societeErrors->any())
<script>
    window.addEventListener('DOMContentLoaded', () => {
        const modalEl = document.getElementById('kt_modal_new_societe');
        new bootstrap.Modal(modalEl).show();
    });
</script>
@endif
@if (session('success'))
<script>
    window.addEventListener('DOMContentLoaded', () => {
        showCustomToast("{{ session('success') }}", "success");

        // Fermer le modal
        const modalEl = document.getElementById('kt_modal_new_societe');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if(modal) modal.hide();
    });
</script>
@endif
