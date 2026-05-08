<div class="modal fade" id="kt_appareil_edit" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">

            <form class="form" id="kt_appareil_edit_form" method="POST" enctype="multipart/form-data">
                @csrf

                <div id="edit_existing_photos_inputs">
                    <input type="hidden" name="existing_photos[]" value="appareils/photo.jpg">
                </div>

                <div class="modal-header">
                    <h2>Modifier un appareil</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <span class="svg-icon svg-icon-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                    transform="rotate(-45 6 17.3137)" fill="black" />
                                <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                    transform="rotate(45 7.41422 6)" fill="black" />
                            </svg>
                        </span>
                    </div>
                </div>

                <div class="modal-body py-10 px-lg-17">
                    <div class="row mb-5">

                        <div class="col-md-6">
                            <label class="required fs-5 fw-bold mb-2">Nom de l'appareil</label>
                            <input type="text"
                                   class="form-control form-control-solid"
                                   name="nom"
                                   id="edit_nom"
                                   required />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Marque</label>
                            <input type="text"
                                   class="form-control form-control-solid"
                                   name="marque"
                                   id="edit_marque" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Provenance</label>
                            <input type="text"
                                   class="form-control form-control-solid"
                                   name="provenance"
                                   id="edit_provenance" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">
                                Entrepôt<span class="text-danger">*</span>
                            </label>
                            <select
                                class="form-select form-select-solid"
                                name="entrepot"
                                id="edit_entrepot"
                                data-control="select2"
                                data-placeholder="Sélectionnez un entrepôt"
                                data-allow-clear="true"
                                data-hide-search="false"
                            >
                                <option value=""></option>
                                @foreach($entrepots as $entrepot)
                                    <option value="{{ $entrepot->nom }}">{{ $entrepot->nom }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Type</label>
                            <input type="text"
                                   class="form-control form-control-solid"
                                   name="type"
                                   id="edit_type" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Numéro de série</label>
                            <input type="text"
                                   class="form-control form-control-solid"
                                   name="numero_serie"
                                   id="edit_numero_serie" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Code équipement</label>
                            <input type="text"
                                   class="form-control form-control-solid"
                                   name="code_equipement"
                                   id="edit_code_equipement" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Désignation</label>
                            <input type="text"
                                   class="form-control form-control-solid"
                                   name="designation"
                                   id="edit_designation" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Domaine de mesure</label>
                            <input type="text"
                                   class="form-control form-control-solid"
                                   name="domaine_mesure"
                                   id="edit_domaine_mesure" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Plage de mesure</label>
                            <input type="text"
                                   class="form-control form-control-solid"
                                   name="plage_mesure"
                                   id="edit_plage_mesure" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Fournisseur</label>
                            <input type="text"
                                   class="form-control form-control-solid"
                                   name="fournisseur"
                                   id="edit_fournisseur" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Bon de commande / Facture</label>
                            <input type="text"
                                   class="form-control form-control-solid"
                                   name="bon_commande"
                                   id="edit_bon_commande" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Laboratoire</label>
                            <input type="text"
                                   class="form-control form-control-solid"
                                   name="laboratoire"
                                   id="edit_laboratoire" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">N° certificat</label>
                            <input type="text"
                                   class="form-control form-control-solid"
                                   name="certificat_numero"
                                   id="edit_certificat_numero" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Date certificat</label>
                            <input type="date"
                                   class="form-control form-control-solid"
                                   name="date_certificat"
                                   id="edit_date_certificat" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Périodicité (mois)</label>
                            <input type="number"
                                   class="form-control form-control-solid"
                                   name="periodicite"
                                   id="edit_periodicite" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Date réception</label>
                            <input type="date"
                                   class="form-control form-control-solid"
                                   name="date_reception"
                                   id="edit_date_reception" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Date mise en service</label>
                            <input type="date"
                                   class="form-control form-control-solid"
                                   name="date_mise_service"
                                   id="edit_date_mise_service" />
                        </div>

                        <div class="col-12">
                            <label class="fw-bold mb-2">Photos existantes</label>
                            <div id="edit_existing_photos" class="d-flex flex-wrap gap-2"></div>
                            <div id="edit_existing_photos_inputs"></div>
                        </div>

                        <div class="col-12 mt-4">
                            <label class="fw-bold mb-2">
                                Ajouter des photos
                                <span class="text-muted d-block mb-2">
                                    Formats acceptés : JPG, JPEG, PNG - Taille max : 5 Mo
                                </span>
                            </label>
                            <input type="file"
                                   name="photos[]"
                                   id="edit_photo_input"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png"
                                   multiple>
                            <div id="edit_new_photos_preview" class="d-flex flex-wrap gap-2 mt-3"></div>
                        </div>

                        <div class="col-12">
    <label class="fw-bold mb-2">Guide existant</label>

    <!-- affichage -->
    <div id="edit_existing_guides" class="d-flex flex-column gap-2"></div>

    <!-- input caché (UN seul guide) -->
    <div id="edit_existing_guides_inputs"></div>
</div>

<div class="col-12 mt-4">
    <label class="fw-bold mb-2">
        Remplacer le guide
        <span class="text-muted d-block mb-2">
            Formats acceptés : PDF, DOC, DOCX - Taille max : 10 Mo
        </span>
    </label>

    <input type="file"
           name="guides"
           id="edit_guides_input"
           class="form-control"
           accept=".pdf,.doc,.docx">
</div>

<div class="col-md-6">
                        <label class="fw-bold mb-2">
                            Statut des informations
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            class="form-select form-select-solid"
                            name="statut_info"
                            id="edit_statut_info"
                            data-control="select2"
                            data-placeholder="Sélectionnez un statut"
                            data-hide-search="false"
                        >
                            <option value=""></option>

                            <option value="1">Complet</option>

                            <option value="0">Incomplet</option>
                        </select>
                    </div>
                        

                    </div>
                </div>
                <div class="modal-footer flex-center">
                    <button type="reset"
                            class="btn btn-light me-3"
                            data-bs-dismiss="modal">
                        Annuler
                    </button>

                    <button type="submit"
                            id="edit_user_submit"
                            class="btn btn-primary">
                        <span class="indicator-label">Mettre à jour</span>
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