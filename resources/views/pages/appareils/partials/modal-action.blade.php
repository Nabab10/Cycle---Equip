@php
    $societe = auth()->user()->getSociete();
@endphp

<div class="modal fade" id="kt_modal_create_api_key" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">

            <div class="modal-header" id="kt_modal_create_api_key_header">
                <h2>Ajouter une action</h2>
                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <span class="svg-icon svg-icon-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24">
                            <rect opacity="0.5" x="6" y="17.3" width="16" height="2" rx="1" transform="rotate(-45 6 17.3)" fill="black" />
                            <rect x="7.4" y="6" width="16" height="2" rx="1" transform="rotate(45 7.4 6)" fill="black" />
                        </svg>
                    </span>
                </div>
            </div>

            <form id="kt_modal_create_api_key_form" class="form" method="POST" action="{{ route('actions.store') }}">
                @csrf

                <!-- ID APPAREIL -->
                <input type="hidden" name="appareil_id" id="appareil_id" value="{{ old('appareil_id') }}">

                <div class="modal-body py-10 px-lg-17">
                    <div class="scroll-y me-n7 pe-7" id="kt_modal_create_api_key_scroll" data-kt-scroll="true">

                        <!-- Notice -->
                        <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed mb-10 p-6">
                            <div class="fw-bold">
                                <h4 class="text-gray-900 fw-bolder">{{ $societe ? $societe->nom : 'Toutes les sociétés' }}</h4>
                                <div class="fs-6 text-gray-700">Enregistrer les actions réalisées sur l’appareil</div>
                            </div>
                        </div>

                        <!-- Deux champs par ligne -->
                        <div class="row gx-5">

                            <div class="col-md-6 mb-5 fv-row">
                                <label class="required fs-5 fw-bold mb-2">Action réalisée</label>
                                <select name="categorie" id="categorie" data-control="select2"
                                        class="form-select form-select-solid @error('categorie') is-invalid @enderror">
                                    <option value="">Sélectionnez une action</option>
                                    <option value="Réception" {{ old('categorie') == 'Réception' ? 'selected' : '' }}>Réception</option>
                                    <option value="Calibration" {{ old('categorie') == 'Calibration' ? 'selected' : '' }}>Calibration</option>
                                    <option value="Vérification intermédiaire" {{ old('categorie') == 'Vérification intermédiaire' ? 'selected' : '' }}>Vérification intermédiaire</option>
                                    <option value="Maintenance" {{ old('categorie') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    <option value="Non-conformité détectée" {{ old('categorie') == 'Non-conformité détectée' ? 'selected' : '' }}>Non-conformité détectée</option>
                                    <option value="Mise en quarantaine" {{ old('categorie') == 'Mise en quarantaine' ? 'selected' : '' }}>Mise en quarantaine</option>
                                    <option value="Mise au rebut" {{ old('categorie') == 'Mise au rebut' ? 'selected' : '' }}>Mise au rebut</option>
                                    <option value="Prêter" {{ old('categorie') == 'Prêter' ? 'selected' : '' }}>Prêter</option>
                                    <option value="Rendre / Rembourser" {{ old('categorie') == 'Rendre / Rembourser' ? 'selected' : '' }}>Rendre / Rembourser</option>
                                    <option value="autre" {{ old('categorie') == 'autre' ? 'selected' : '' }}>Autre</option>
                                </select>
                                @error('categorie')
                                <div class="invalid-feedback mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-5 fv-row" id="autre_container" style="display:none;">
                                <label class="fs-5 fw-bold mb-2">Préciser</label>
                                <input type="text" name="autre" value="{{ old('autre') }}"
                                       class="form-control form-control-solid @error('autre') is-invalid @enderror">
                                @error('autre')
                                <div class="invalid-feedback mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-5 fv-row">
                                <label class="fs-5 fw-bold mb-2">Intervenant</label>
                                <input type="text" name="intervenant" value="{{ old('intervenant') }}"
                                       class="form-control form-control-solid @error('intervenant') is-invalid @enderror">
                                @error('intervenant')
                                <div class="invalid-feedback mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-5 fv-row">
                                <label class="fs-5 fw-bold mb-2">Résultat / Constat</label>
                                <input type="text" name="resultat" value="{{ old('resultat') }}"
                                       class="form-control form-control-solid @error('resultat') is-invalid @enderror">
                                @error('resultat')
                                <div class="invalid-feedback mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-5 fv-row">
                                <label class="fs-5 fw-bold mb-2">Décision / Statut</label>
                                <input type="text" name="decision" value="{{ old('decision') }}"
                                       class="form-control form-control-solid @error('decision') is-invalid @enderror">
                                @error('decision')
                                <div class="invalid-feedback mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-5 fv-row">
                                <label class="fs-5 fw-bold mb-2">Pièces</label>
                                <input type="text" name="piece" value="{{ old('piece') }}"
                                       class="form-control form-control-solid @error('piece') is-invalid @enderror">
                                @error('piece')
                                <div class="invalid-feedback mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-5 fv-row">
                                <label class="required fs-5 fw-bold mb-2">Date de l'action</label>
                                <input type="date" name="date_action" value="{{ old('date_action') }}"
                                       class="form-control form-control-solid @error('date_action') is-invalid @enderror">
                                @error('date_action')
                                <div class="invalid-feedback mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-5 fv-row">
                                <label class="fs-5 fw-bold mb-2">Description (Optionnel)</label>
                                <textarea name="description" rows="3"
                                          class="form-control form-control-solid @error('description') is-invalid @enderror"
                                          placeholder="Ajoutez une description">{{ old('description') }}</textarea>
                                @error('description')
                                <div class="invalid-feedback mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                        </div> <!-- row -->

                    </div>
                </div>

                <div class="modal-footer flex-center">
                    <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <span class="indicator-label">Enregistrer</span>
                        <span class="indicator-progress">
                            Please wait...
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                        </span>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>