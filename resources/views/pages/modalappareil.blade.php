<div class="modal fade" id="kt_modal_new_address" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">

            <form id="appareilForm" class="form" method="POST" enctype="multipart/form-data" action="{{ route('appareils.store') }}">
                @csrf

                <div class="modal-header">
                    <h2>Ajouter un appareil</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">✕</div>
                </div>

                @php
                    $societe = auth()->user()->getSociete();
                @endphp

                <div class="modal-body py-10 px-lg-17">

                    <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed mb-9 p-6">
                        <div class="fw-bold">
                            <h4 class="text-gray-900 fw-bolder">
                                {{ $societe ? $societe->nom : 'Toutes les sociétés' }}
                            </h4>
                            <div class="fs-6 text-gray-700">
                                Ajouter un appareil de l'entreprise
                            </div>
                        </div>
                    </div>

                    <div class="row mb-5">

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">
                                Nom<span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                name="nom"
                                class="form-control form-control-solid @error('nom') is-invalid @enderror"
                                value="{{ old('nom') }}">

                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Marque / Modèle</label>
                            <input type="text" name="marque" class="form-control form-control-solid" value="{{ old('marque') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Type d'équipement</label>
                            <input type="text" name="type" class="form-control form-control-solid" value="{{ old('type') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Numéro de série</label>
                            <input type="text" name="numero_serie" class="form-control form-control-solid" value="{{ old('numero_serie') }}">
                        </div>

                        <!-- NOUVEAUX CHAMPS -->
                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Code équipement</label>
                            <input type="text" name="code_equipement" class="form-control form-control-solid" value="{{ old('code_equipement') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Désignation</label>
                            <input type="text" name="designation" class="form-control form-control-solid" value="{{ old('designation') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Domaine de mesure</label>
                            <input type="text" name="domaine_mesure" class="form-control form-control-solid" value="{{ old('domaine_mesure') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Plage de mesure</label>
                            <input type="text" name="plage_mesure" class="form-control form-control-solid" value="{{ old('plage_mesure') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Fournisseur</label>
                            <input type="text" name="fournisseur" class="form-control form-control-solid" value="{{ old('fournisseur') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Bon de commande / Facture</label>
                            <input type="text" name="bon_commande" class="form-control form-control-solid" value="{{ old('bon_commande') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Laboratoire ayant réalisé la calibration</label>
                            <input type="text" name="laboratoire" class="form-control form-control-solid" value="{{ old('laboratoire') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">N° certificat</label>
                            <input type="text" name="certificat_numero" class="form-control form-control-solid" value="{{ old('certificat_numero') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Date certificat</label>
                            <input type="date" name="date_certificat" class="form-control form-control-solid" value="{{ old('date_certificat') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Périodicité de calibration (en mois)</label>
                            <input type="number"
                                name="periodicite"
                                class="form-control form-control-solid"
                                value="{{ old('periodicite') }}"
                                min="0">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Date réception</label>
                            <input type="date" name="date_reception" class="form-control form-control-solid" value="{{ old('date_reception') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Date mise en service</label>
                            <input type="date" name="date_mise_service" class="form-control form-control-solid" value="{{ old('date_mise_service') }}">
                        </div>

                    </div>

                    <!-- PHOTOS MULTIPLES -->
<div class="mb-5">
    <label class="fw-bold mb-2">Photos</label>

    <div id="photos-container">
        <div class="d-flex mb-2">
            <input type="file" name="photos[]" class="form-control" accept="image/*">
            <button type="button" class="btn btn-success ms-2 photo-btn">+</button>
        </div>
    </div>

    @error('photos.*')
        <div class="text-danger">{{ $message }}</div>
    @enderror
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

<script>
document.addEventListener('click', function(e) {
    const container = document.getElementById('photos-container');

    // Ajouter un nouvel input
    if (e.target.classList.contains('photo-btn') && e.target.innerText === '+') {
        if(container.querySelectorAll('input[type="file"]').length >= 10){
            alert("Vous ne pouvez pas ajouter plus de 10 photos.");
            return;
        }

        const div = document.createElement('div');
        div.classList.add('d-flex', 'mb-2');

        div.innerHTML = `
            <input type="file" name="photos[]" class="form-control" accept="image/*">
            <button type="button" class="btn btn-danger ms-2 photo-btn">-</button>
        `;

        container.appendChild(div);
    }

    // Supprimer un input
    if (e.target.classList.contains('photo-btn') && e.target.innerText === '-') {
        e.target.parentElement.remove();
    }
});

// Changer - en + lorsque l'utilisateur sélectionne une image
document.getElementById('photos-container').addEventListener('change', function(e) {
    if (e.target.type === 'file' && e.target.files.length > 0) {
        const btn = e.target.parentElement.querySelector('.photo-btn');
        if (btn.innerText === '-') {
            btn.innerText = '+';
            btn.classList.remove('btn-danger');
            btn.classList.add('btn-success');
        }
    }
});
</script>

{{-- ⚡ Ouvrir le modal si erreurs --}}
@if ($errors->any('appareilErrors'))
<script>
    window.addEventListener('DOMContentLoaded', () => {
        new bootstrap.Modal(document.getElementById('kt_modal_new_address')).show();
    });
</script>
@endif

{{-- ⚡ Afficher toast si succès --}}
@if (session('success'))
<script>
    window.addEventListener('DOMContentLoaded', () => {
        showCustomToast("{{ session('success') }}", "success"); // Utilise ton helper de toast
        const modalEl = document.getElementById('kt_modal_new_address');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if(modal) modal.hide();
    });
</script>
@endif