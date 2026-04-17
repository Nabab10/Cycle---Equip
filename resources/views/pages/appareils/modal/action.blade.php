@php
    $societe = auth()->user()->getSociete();
@endphp
<div class="modal fade" id="action_modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">
            <div class="modal-header" id="action_modal_header">
                <h2>Ajouter une action</h2>
                <button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal"
                        aria-label="Fermer">✕</button>
            </div>
            <form id="action_modal_form" class="form" method="POST" action="{{ route('actions.store') }}">
                @csrf
                <input type="hidden" name="appareil_id" id="appareil_id" value="{{ old('appareil_id') }}">
                <div class="modal-body py-10 px-lg-17">
                    <div class="scroll-y me-n7 pe-7" id="action_modal_scroll" data-kt-scroll="true">
                        <!-- Notice -->
                        <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed mb-10 p-6">
                            <div class="fw-bold">
                                <h4 class="text-gray-900 fw-bolder">{{ $societe ? $societe->nom : 'Toutes les sociétés' }}</h4>
                                <div class="fs-6 text-gray-700">Enregistrer les actions réalisées sur l’appareil</div>
                            </div>
                        </div>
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
                                    <option value="Prêter" {{ old('categorie') == 'Prêter' ? 'selected' : '' }}>Prêt</option>
                                    <option value="Rendre / Rembourser" {{ old('categorie') == 'Rendre / Rembourser' ? 'selected' : '' }}>Emprunt</option>
                                    <option value="autre" {{ old('categorie') == 'autre' ? 'selected' : '' }}>Autre</option>
                                </select>
                                @error('categorie')
                                <div class="invalid-feedback mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-5 fv-row" id="autre_container" style="display:none;">
                                <label class="fs-5 fw-bold mb-2 required">Préciser</label>
                                <input type="text" name="autre" value="{{ old('autre') }}"
                                       class="form-control form-control-solid @error('autre') is-invalid @enderror">
                                @error('autre')
                                <div class="invalid-feedback mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-5 fv-row">
                                <label class="fs-5 fw-bold mb-2">Intervenant</label>
                                <span class="badge badge-light" id="intervenant_counter">0/255</span>
                                <input type="text" name="intervenant" value="{{ old('intervenant') }}" maxlength="255"
                                       class="form-control form-control-solid @error('intervenant') is-invalid @enderror">
                                @error('intervenant')
                                <div class="invalid-feedback mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-5 fv-row">
                                <label class="fs-5 fw-bold mb-2">Résultat / Constat </label>
                                <span class="badge badge-light" id="resultat_counter">0/255</span>
                                <input type="text" name="resultat" value="{{ old('resultat') }}" maxlength="255"
                                       class="form-control form-control-solid @error('resultat') is-invalid @enderror">
                                @error('resultat')
                                <div class="invalid-feedback mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-5 fv-row">
                                <label class="fs-5 fw-bold mb-2">Décision / Statut</label>
                                <span class="badge badge-light" id="decision_counter">0/255</span>
                                <input type="text" name="decision" value="{{ old('decision') }}" maxlength="255"
                                       class="form-control form-control-solid @error('decision') is-invalid @enderror">
                                @error('decision')
                                <div class="invalid-feedback mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-5 fv-row">
                                <label class="fs-5 fw-bold mb-2">Pièces</label>
                                <span class="badge badge-light" id="piece_counter">0/255</span>
                                <input type="text" name="piece" value="{{ old('piece') }}" maxlength="255"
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
                                <span class="badge badge-light" id="description_counter">0/1000 mots</span>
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
                    <button type="submit" id="appareil_submit" class="btn btn-primary">
                        <span class="indicator-label">Enregistrer</span>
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