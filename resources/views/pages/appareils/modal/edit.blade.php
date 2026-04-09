   <!-- MODAL EDIT DEVICE -->
   <div class="modal fade" id="kt_modal_edit_address" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">

            <form class="form" id="kt_modal_edit_address_form" method="POST">
                @csrf
                @method('PUT')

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
                            <input type="text" class="form-control form-control-solid" name="nom" id="edit_nom"
                                required />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Marque</label>
                            <input type="text" class="form-control form-control-solid" name="marque"
                                id="edit_marque" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Type</label>
                            <input type="text" class="form-control form-control-solid" name="type" id="edit_type" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Numéro de série</label>
                            <input type="text" class="form-control form-control-solid" name="numero_serie"
                                id="edit_numero_serie" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Code équipement</label>
                            <input type="text" class="form-control form-control-solid" name="code_equipement"
                                id="edit_code_equipement" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Désignation</label>
                            <input type="text" class="form-control form-control-solid" name="designation"
                                id="edit_designation" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Domaine de mesure</label>
                            <input type="text" class="form-control form-control-solid" name="domaine_mesure"
                                id="edit_domaine_mesure" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Plage de mesure</label>
                            <input type="text" class="form-control form-control-solid" name="plage_mesure"
                                id="edit_plage_mesure" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Fournisseur</label>
                            <input type="text" class="form-control form-control-solid" name="fournisseur"
                                id="edit_fournisseur" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Bon de commande / Facture</label>
                            <input type="text" class="form-control form-control-solid" name="bon_commande"
                                id="edit_bon_commande" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Laboratoire</label>
                            <input type="text" class="form-control form-control-solid" name="laboratoire"
                                id="edit_laboratoire" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">N° certificat</label>
                            <input type="text" class="form-control form-control-solid" name="certificat_numero"
                                id="edit_certificat_numero" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Date certificat</label>
                            <input type="date" class="form-control form-control-solid" name="date_certificat"
                                id="edit_date_certificat" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Périodicité (mois)</label>
                            <input type="number" class="form-control form-control-solid" name="periodicite"
                                id="edit_periodicite" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Date réception</label>
                            <input type="date" class="form-control form-control-solid" name="date_reception"
                                id="edit_date_reception" />
                        </div>

                        <div class="col-md-6">
                            <label class="fs-5 fw-bold mb-2">Date mise en service</label>
                            <input type="date" class="form-control form-control-solid" name="date_mise_service"
                                id="edit_date_mise_service" />
                        </div>

                    </div>

                </div>

                <div class="modal-footer flex-center">
                    <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal">Annuler</button>

                    <button type="submit" class="btn btn-primary">
                        Mettre à jour
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
