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

    <select id="societeSelect" name="nom_select" class="form-select form-select-solid @error('nom', 'societeErrors') is-invalid @enderror">
        <option value="">-- Sélectionnez une société --</option>
        <option value="DELCOM GROUP" {{ old('nom_select') == 'DELCOM GROUP' ? 'selected' : '' }}>DELCOM GROUP</option>
        <option value="URPHORAN" {{ old('nom_select') == 'URPHORAN' ? 'selected' : '' }}>URPHORAN</option>
        <option value="AUTRE" {{ old('nom_select') == 'AUTRE' ? 'selected' : '' }}>AUTRE</option>
    </select>

    <input type="text" id="societeOtherInput" name="nom" 
       value="{{ old('nom') }}" 
       placeholder="Entrez le nom de la société"
       class="form-control form-control-solid mt-3 @error('nom', 'societeErrors') is-invalid @enderror"
       style="{{ old('nom_select') === 'AUTRE' ? 'display:block;' : 'display:none;' }}">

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
    <label class="required fs-5 fw-bold mb-2">Téléphone</label>

    <input type="number" name="telephone" value="{{ old('telephone') }}" 
           class="form-control form-control-solid @error('telephone', 'societeErrors') is-invalid @enderror"
           min="0" step="1" placeholder="Entrez un numéro valide">
    
    @error('telephone', 'societeErrors')
        <div class="text-danger mt-2">{{ $message }}</div>
    @enderror
</div>

                        

                    </div>

                </div>

                <div class="modal-footer flex-center">
                    <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal">Annuler</button>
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

<script>
document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('societeSelect');
    const otherInput = document.getElementById('societeOtherInput');

    function toggleOtherInput() {
        if (select.value === 'AUTRE') {
            otherInput.style.display = 'block';
           
        } else {
            otherInput.style.display = 'none';
            otherInput.required = false;
        }
    }

    toggleOtherInput();
    select.addEventListener('change', toggleOtherInput);
});
</script>
