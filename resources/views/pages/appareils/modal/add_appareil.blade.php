<div class="modal fade" id="kt_modal_new_address" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered mw-750px">
        <div class="modal-content">

            <form id="appareilForm" class="form" method="POST" enctype="multipart/form-data"
                action="{{ route('appareils.store') }}">
                @csrf

                <div class="modal-header">
                    <h2>Ajouter un appareil</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">✕</div>
                </div>

                @php
                    $accessibleSocietes = $accessibleSocietes ?? collect();
                    $defaultSociete = $accessibleSocietes->count() === 1 ? $accessibleSocietes->first() : null;
                    $societe = $defaultSociete;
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

                    @if($accessibleSocietes->count() > 1)
                        <div class="mb-7">
                            <label class="fw-bold mb-2">
                                Structure<span class="text-danger">*</span>
                            </label>
                            <select
                                name="societe_id"
                                id="appareil_societe_id"
                                class="form-select form-select-solid"
                                data-control="select2"
                                data-placeholder="Selectionnez une structure"
                                data-hide-search="false"
                            >
                                <option value=""></option>
                                @foreach($accessibleSocietes as $accessibleSociete)
                                    <option value="{{ $accessibleSociete->id }}">
                                        {{ $accessibleSociete->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @elseif($defaultSociete)
                        <input type="hidden" name="societe_id" id="appareil_societe_id" value="{{ $defaultSociete->id }}">
                    @endif

                    <div class="row mb-5">

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">
                                Nom<span class="text-danger">*</span>
                            </label>

                            <input type="text" name="nom"
                                class="form-control form-control-solid @error('nom') is-invalid @enderror"
                                value="{{ old('nom') }}">

                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Marque / Modèle</label>
                            <input type="text" name="marque" class="form-control form-control-solid"
                                value="{{ old('marque') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Type d'équipement</label>
                            <input type="text" name="type" class="form-control form-control-solid"
                                value="{{ old('type') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Provenance</label>
                            <input type="text" name="provenance" class="form-control form-control-solid"
                                value="{{ old('provenance') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">
                                Entrepôt<span class="text-danger">*</span>
                            </label>
                            <select name="entrepot" class="form-select form-select-solid" data-control="select2"
                                data-placeholder="Sélectionnez un entrepôt" data-allow-clear="true"
                                data-hide-search="false">
                                <option value=""></option>
                                @foreach($entrepots as $entrepot)
                                    <option value="{{ $entrepot->nom }}" data-societe-id="{{ $entrepot->societe_id }}" {{ old('entrepot') === $entrepot->nom ? 'selected' : '' }}>
                                        {{ $entrepot->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Numéro de série</label>
                            <input type="text" name="numero_serie" class="form-control form-control-solid"
                                value="{{ old('numero_serie') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Code équipement</label>
                            <input type="text" name="code_equipement" class="form-control form-control-solid"
                                value="{{ old('code_equipement') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Désignation</label>
                            <input type="text" name="designation" class="form-control form-control-solid"
                                value="{{ old('designation') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Domaine de mesure</label>
                            <input type="text" name="domaine_mesure" class="form-control form-control-solid"
                                value="{{ old('domaine_mesure') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Plage de mesure</label>
                            <input type="text" name="plage_mesure" class="form-control form-control-solid"
                                value="{{ old('plage_mesure') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Fournisseur</label>
                            <input type="text" name="fournisseur" class="form-control form-control-solid"
                                value="{{ old('fournisseur') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Bon de commande / Facture</label>
                            <input type="text" name="bon_commande" class="form-control form-control-solid"
                                value="{{ old('bon_commande') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Laboratoire ayant réalisé la calibration</label>
                            <input type="text" name="laboratoire" class="form-control form-control-solid"
                                value="{{ old('laboratoire') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">N° certificat</label>
                            <input type="text" name="certificat_numero" class="form-control form-control-solid"
                                value="{{ old('certificat_numero') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Date certificat</label>
                            <input type="date" name="date_certificat" class="form-control form-control-solid"
                                value="{{ old('date_certificat') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Périodicité de calibration (en mois)</label>
                            <input type="number" name="periodicite" class="form-control form-control-solid"
                                value="{{ old('periodicite') }}" min="0">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Date réception</label>
                            <input type="date" name="date_reception" class="form-control form-control-solid"
                                value="{{ old('date_reception') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold mb-2">Date mise en service</label>
                            <input type="date" name="date_mise_service" class="form-control form-control-solid"
                                value="{{ old('date_mise_service') }}">
                        </div>

                    </div>

                    <div class="mb-5">
                        <label class="fw-bold mb-2">
                            Photos
                            <span class="text-muted d-block mb-2">
                                Formats acceptés : JPG, JPEG, PNG, SVG - Taille max : 5 Mo
                            </span>
                        </label>

                        <input type="file" id="photo-input" name="photos[]" class="form-control"
                            accept=".jpg,.jpeg,.png," multiple>

                        <!-- Galerie preview -->
                        <div id="preview-container" class="d-flex flex-wrap mt-3"></div>

                        @error('photos.*')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-5">
                        <label class="fw-bold mb-2">
                            Guide d'utilisation
                            <span class="text-muted d-block mb-2">
                                Formats acceptés : PDF, DOC, DOCX - Taille max : 10 Mo
                            </span>
                        </label>

                        <input type="file" name="guides" class="form-control" accept=".pdf,.doc,.docx">

                        @error('guides.*')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                    <label class="fw-bold mb-2">
                        Statut des informations<span class="text-danger">*</span>
                    </label>

                    <select name="statut_info"
                        class="form-select form-select-solid @error('statut_info') is-invalid @enderror"
                        data-control="select2"
                        data-placeholder="Sélectionnez un statut"
                        data-hide-search="false">

                        <option value=""></option>

                        <option value="1" {{ old('statut_info') == '1' ? 'selected' : '' }}>
                            Complet
                        </option>

                        <option value="0" {{ old('statut_info') == '0' ? 'selected' : '' }}>
                            Incomplet
                        </option>
                    </select>

                    @error('statut_info')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                </div>

                <div class="modal-footer flex-center">
                    <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal">
                        Annuler
                    </button>

                    <button type="submit" id="appareil_submit" class="btn btn-primary">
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
