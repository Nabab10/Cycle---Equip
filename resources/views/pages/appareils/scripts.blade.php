<script>
    $(function () {
        const $form = $('#appareilForm');
        const $submitBtn = $('#appareil_submit');
        const $societeSelect = $('#appareil_societe_id');
        const $entrepotSelect = $form.find('[name="entrepot"]');
        let filesArray = [];
        function showToast(message, type = 'success') {
            Toastify({
                text: message,
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: type === 'success' ? "#28a745" : "#dc3545",
            }).showToast();
        }
        function startLoading() {
            $submitBtn.prop('disabled', true);
            $submitBtn.find('.indicator-label').hide();
            $submitBtn.find('.indicator-progress').show();
        }
        function stopLoading() {
            $submitBtn.prop('disabled', false);
            $submitBtn.find('.indicator-label').show();
            $submitBtn.find('.indicator-progress').hide();
        }
        function clearErrors() {
            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('.invalid-feedback').remove();
        }
        function showFieldErrors(errors) {
            Object.keys(errors).forEach(function (field) {
                const messages = errors[field];

                let $field;

                if (field.indexOf('.') === -1) {
                    $field = $form.find('[name="' + field + '"]');
                } else {
                    const baseField = field.split('.')[0];
                    $field = $form.find('[name="' + baseField + '[]"]');
                }

                if ($field.length) {
                    $field.addClass('is-invalid');
                    if (!$field.next('.invalid-feedback').length) {
                        $field.after('<div class="invalid-feedback">' + messages[0] + '</div>');
                    }
                }
            });
        }
  
        const input = document.getElementById('photo-input');
        const previewContainer = document.getElementById('preview-container');

        if (input) {
            input.addEventListener('change', function (e) {
                const files = Array.from(e.target.files);
                files.forEach(file => filesArray.push(file));
                renderPreview();
            });
        }
        function renderPreview() {
            if (!previewContainer) return;

            previewContainer.innerHTML = '';

            filesArray.forEach((file, index) => {

                const reader = new FileReader();

                reader.onload = function (e) {

                    const div = document.createElement('div');
                    div.classList.add('position-relative', 'me-2', 'mb-2');

                    div.innerHTML = `
                    <img src="${e.target.result}" 
                         class="img-thumbnail" 
                         style="width:120px; height:120px; object-fit:cover;">

                    <button type="button" 
                        class="btn btn-danger btn-sm position-absolute top-0 end-0 remove-img"
                        data-index="${index}">
                        ✕
                    </button>
                `;

                    previewContainer.appendChild(div);
                };

                reader.readAsDataURL(file);
            });

            updateInputFiles();
        }
        if (previewContainer) {
            previewContainer.addEventListener('click', function (e) {
                if (e.target.classList.contains('remove-img')) {
                    const index = e.target.getAttribute('data-index');
                    filesArray.splice(index, 1);
                    renderPreview();
                }
            });
        }

        function updateInputFiles() {
            const dataTransfer = new DataTransfer();

            filesArray.forEach(file => {
                dataTransfer.items.add(file);
            });

            if (input) {
                input.files = dataTransfer.files;
            }
        }

        function filterEntrepotsBySociete(societeId) {
            if (!$entrepotSelect.length) return;

            const currentValue = $entrepotSelect.val();
            let currentValueStillVisible = !currentValue;

            $entrepotSelect.find('option').each(function () {
                const $option = $(this);
                const optionValue = $option.val();
                const optionSocieteId = String($option.data('societe-id') || '');
                const isPlaceholder = !optionValue;
                const isVisible = isPlaceholder || !societeId || optionSocieteId === String(societeId);

                $option.prop('disabled', !isVisible);
                $option.prop('hidden', !isVisible);

                if (isVisible && optionValue === currentValue) {
                    currentValueStillVisible = true;
                }
            });

            if (!currentValueStillVisible) {
                $entrepotSelect.val('').trigger('change');
                return;
            }

            $entrepotSelect.trigger('change.select2');
        }

        if ($societeSelect.length) {
            filterEntrepotsBySociete($societeSelect.val());
            $societeSelect.on('change', function () {
                filterEntrepotsBySociete($(this).val());
            });
        }

        $form.on('submit', function (e) {
            e.preventDefault();

            clearErrors();
            startLoading();

            const formData = new FormData(this);

            $.ajax({
                url: $form.attr('action'),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })

                .done(function (response) {

                    showToast(response.message || 'Appareil ajouté avec succès');

                    $form[0].reset();
                    filesArray = [];
                    renderPreview();
                    if ($societeSelect.length) {
                        filterEntrepotsBySociete($societeSelect.val());
                    }

                    const modalEl = document.getElementById('kt_modal_new_address');
                    const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                    modal.hide();

                    $('#kt_modal_new_address')
                        .off('hidden.bs.modal.appareilReload')
                        .on('hidden.bs.modal.appareilReload', function () {
                            location.reload();
                        });
                })

                .fail(function (xhr) {

                    if (xhr.status === 422 && xhr.responseJSON.errors) {
                        showFieldErrors(xhr.responseJSON.errors);
                        showToast('Veuillez corriger les erreurs.', 'error');
                    } else {
                        showToast('Erreur lors de l\'ajout.', 'error');
                    }
                })

                .always(function () {
                    stopLoading();
                });
        });

    });

    //Modifier un appareil
  $(function () {

    const $form = $('#kt_appareil_edit_form');
    const $submitBtn = $form.find('button[type="submit"]');
    let appareilId = null;

    function showToast(message, type = 'success') {
        Toastify({
            text: message,
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: type === 'success' ? "#28a745" : "#dc3545",
        }).showToast();
    }

    function clearErrors() {
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.invalid-feedback').remove();
    }

    function showFieldErrors(errors) {
        Object.keys(errors).forEach(field => {
            const messages = errors[field];
            const $field = $form.find('[name="' + field + '"]');

            if ($field.length) {
                $field.addClass('is-invalid');

                if (!$field.next('.invalid-feedback').length) {
                    $field.after(`<div class="invalid-feedback">${messages[0]}</div>`);
                }
            }
        });
    }

    function startLoading() {
        $submitBtn.prop('disabled', true);
        $submitBtn.data('old-text', $submitBtn.text());
        $submitBtn.text('Chargement...');
    }

    function stopLoading() {
        $submitBtn.prop('disabled', false);
        $submitBtn.text($submitBtn.data('old-text') || 'Mettre à jour');
    }

    // =========================
    // OPEN MODAL + LOAD DATA
    // =========================
    $(document).on('click', '[data-bs-target="#kt_appareil_edit"]', function () {

        const $btn = $(this);
        appareilId = $btn.data('id');

        $('#edit_nom').val($btn.data('nom'));
        $('#edit_marque').val($btn.data('marque'));
        $('#edit_provenance').val($btn.data('provenance'));
        $('#edit_entrepot').val($btn.data('entrepot'));
        $('#edit_type').val($btn.data('type'));
        $('#edit_numero_serie').val($btn.data('numero_serie'));
        $('#edit_code_equipement').val($btn.data('code_equipement'));
        $('#edit_designation').val($btn.data('designation'));
        $('#edit_domaine_mesure').val($btn.data('domaine_mesure'));
        $('#edit_plage_mesure').val($btn.data('plage_mesure'));
        $('#edit_fournisseur').val($btn.data('fournisseur'));
        $('#edit_bon_commande').val($btn.data('bon_commande'));
        $('#edit_laboratoire').val($btn.data('laboratoire'));
        $('#edit_certificat_numero').val($btn.data('certificat_numero'));
        $('#edit_date_certificat').val($btn.data('date_certificat'));
        $('#edit_periodicite').val($btn.data('periodicite'));
        $('#edit_date_reception').val($btn.data('date_reception'));
        $('#edit_date_mise_service').val($btn.data('date_mise_service'));

        $('#edit_existing_photos').empty();
        $('#edit_existing_photos_inputs').empty();
        $('#edit_new_photos_preview').empty();
        $('#edit_photo_input').val('');

        $('#edit_existing_guides').empty();
        $('#edit_existing_guides_inputs').empty();
        $('#remove_guide_flag').remove();
        $('#edit_guides_input').val('');
        

        const showUrlTemplate = @json(route('appareils.show', ['appareil' => '__ID__']));
        const showUrl = showUrlTemplate.replace('__ID__', appareilId);
        const storageBase = @json(asset('storage'));

        $.ajax({
            url: showUrl,
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        }).done(function (appareil) {

            // =========================
            // PHOTOS
            // =========================
            const photos = Array.isArray(appareil?.photos) ? appareil.photos : [];

            const $wrapPhotos = $('#edit_existing_photos');
            const $inputsPhotos = $('#edit_existing_photos_inputs');

            if (!photos.length) {
                $wrapPhotos.html('<div class="text-muted">Aucune photo</div>');
            }

            photos.forEach((path, idx) => {

                const inputId = `existing_photo_${appareilId}_${idx}`;
                const src = `${storageBase}/${path}`;

                $wrapPhotos.append(`
                    <div class="position-relative me-2 mb-2" style="width:120px;">
                        <img src="${src}" class="img-thumbnail"
                             style="width:120px;height:120px;object-fit:cover;">
                        <button type="button"
                                class="btn btn-danger btn-sm position-absolute top-0 end-0 js-remove-existing-photo"
                                data-target="${inputId}">
                            ✕
                        </button>
                    </div>
                `);

                $inputsPhotos.append(`
                    <input type="hidden" id="${inputId}" name="existing_photos[]" value="${path}">
                `);
            });

            // =========================
            // GUIDES (1 SEUL)
            // =========================
            const guides = Array.isArray(appareil?.guides) ? appareil.guides : [];
            const guide = guides.length ? guides[0] : null;

            const $wrapGuides = $('#edit_existing_guides');
            const $inputsGuides = $('#edit_existing_guides_inputs');

            if (!guide) {
                $wrapGuides.html('<div class="text-muted">Aucun guide</div>');
            } else {

                const inputId = `existing_guide_${appareilId}`;
                const url = `${storageBase}/${guide.file_path}`;

                $wrapGuides.append(`
                    <div class="d-flex align-items-center justify-content-between border rounded p-2">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-file-earmark-text fs-4"></i>
                            <a href="${url}" target="_blank">
                                ${guide.file_name ?? 'Télécharger le guide'}
                            </a>
                        </div>

                        <button type="button"
                                class="btn btn-sm btn-danger js-remove-existing-guide"
                                data-target="${inputId}">
                            ✕
                        </button>
                    </div>
                `);

                $inputsGuides.append(`
                    <input type="hidden" id="${inputId}" name="existing_guide" value="${guide.id}">
                `);
            }

        });

    });

    // =========================
    // REMOVE PHOTO
    // =========================
    $(document).on('click', '.js-remove-existing-photo', function () {
        const id = $(this).data('target');
        $('#' + id).remove();
        $(this).closest('.position-relative').remove();
    });

    // =========================
    // REMOVE GUIDE
    // =========================
    $(document).on('click', '.js-remove-existing-guide', function () {

    const id = $(this).data('target');

    $('#' + id).remove();
    $(this).closest('.d-flex').remove();

    // flag unique propre
    if (!$('#remove_guide_flag').length) {
        $('#edit_existing_guides_inputs').append(`
            <input type="hidden" name="remove_guide" id="remove_guide_flag" value="1">
        `);
    }
});

    // =========================
    // PHOTO PREVIEW
    // =========================
    $('#edit_photo_input').on('change', function () {

        const $preview = $('#edit_new_photos_preview');
        $preview.empty();

        const files = Array.from(this.files || []);

        files.forEach(file => {
            const reader = new FileReader();

            reader.onload = function (e) {
                $preview.append(`
                    <img src="${e.target.result}"
                         class="img-thumbnail me-2 mb-2"
                         style="width:120px;height:120px;object-fit:cover;">
                `);
            };

            reader.readAsDataURL(file);
        });
    });

    $('#edit_guides_input').on('change', function () {

    // Si un nouveau guide est choisi → on annule suppression
    $('#remove_guide_flag').remove();

});

    // =========================
    // SUBMIT
    // =========================
    $form.on('submit', function (e) {
        e.preventDefault();
        clearErrors();
        startLoading();

        const formData = new FormData(this);

        const updateUrlTemplate = @json(route('appareils.update', ['appareil' => '__ID__']));
        const updateUrl = updateUrlTemplate.replace('__ID__', appareilId);

        $.ajax({
            url: updateUrl,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .done(function (response) {

            showToast(response.message || "Appareil modifié avec succès");

            const modalEl = document.getElementById('kt_appareil_edit');
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();

            setTimeout(() => location.reload(), 500);
        })
        .fail(function (xhr) {

            if (xhr.status === 422) {
                showFieldErrors(xhr.responseJSON.errors);
                showToast("Veuillez corriger les erreurs", "error");
            } else {
                showToast("Erreur lors de la modification", "error");
            }
        })
        .always(function () {
            stopLoading();
        });
    });

});


    //Ajouter une action 
    $(function () {
        const $modal = $('#action_modal');
        const $form = $('#action_modal_form');
        const $submitBtn = $form.find('#appareil_submit');

        let isSubmitting = false;

        function countWords(text) {
            const t = (text || '').trim();
            if (!t) return 0;
            return t.split(/\s+/).filter(Boolean).length;
        }

        function clampWords(text, maxWords) {
            const t = (text || '').trim();
            if (!t) return '';
            const words = t.split(/\s+/).filter(Boolean);
            if (words.length <= maxWords) return text;
            return words.slice(0, maxWords).join(' ');
        }

        function updateCounters() {
            const intervenant = String($form.find('[name="intervenant"]').val() || '');
            const resultat = String($form.find('[name="resultat"]').val() || '');
            const decision = String($form.find('[name="decision"]').val() || '');
            const piece = String($form.find('[name="piece"]').val() || '');
            const description = String($form.find('[name="description"]').val() || '');

            $('#intervenant_counter').text(`${intervenant.length}/255`);
            $('#resultat_counter').text(`${resultat.length}/255`);
            $('#decision_counter').text(`${decision.length}/255`);
            $('#piece_counter').text(`${piece.length}/255`);

            const words = countWords(description);
            $('#description_counter').text(`${words}/1000 mots`);
        }

        function showToast(message, type = 'success') {
            Toastify({
                text: message,
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: type === 'success' ? "#28a745" : "#dc3545",
            }).showToast();
        }
        function clearErrors() {
            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('.invalid-feedback').remove();
        }

        function showFieldErrors(errors) {
            Object.keys(errors).forEach(field => {
                const messages = errors[field];
                const $field = $form.find('[name="' + field + '"]');

                if ($field.length) {
                    $field.addClass('is-invalid');

                    if (!$field.next('.invalid-feedback').length) {
                        $field.after(`<div class="invalid-feedback">${messages[0]}</div>`);
                    }
                }
            });
        }

        function setLoading(state) {
            $submitBtn.prop('disabled', state);

            $submitBtn.find('.indicator-label').toggle(!state);
            $submitBtn.find('.indicator-progress').toggle(state);
        }

        $(document).on('change', '#categorie', function () {
            if ($(this).val() === 'autre') {
                $('#autre_container').stop(true, true).fadeIn(200);
            } else {
                $('#autre_container').stop(true, true).fadeOut(200);
            }
        });

        $modal.on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const appareilId = button?.data('appareil-id') || null;
            $('#appareil_id').val(appareilId);

            clearErrors();
            $form[0].reset();

            $('#autre_container').hide();
            $('#categorie').val('').trigger('change');
            setTimeout(updateCounters, 0);
        });
        $(document).on(
            'input',
            '#action_modal_form [name="intervenant"], #action_modal_form [name="resultat"], #action_modal_form [name="decision"], #action_modal_form [name="piece"]',
            function () {
            updateCounters();
        });
        $(document).on('input', '#action_modal_form [name="description"]', function () {
            const current = String($(this).val() || '');
            const clamped = clampWords(current, 1000);
            if (clamped !== current) {
                $(this).val(clamped);
            }
            updateCounters();
        });

        $form.on('submit', function (e) {
            console.log('envoyé');
            e.preventDefault();
            if (isSubmitting) return;
            const description = String($form.find('[name="description"]').val() || '');
            if (countWords(description) > 1000) {
                showToast('La description est limitée à 1000 mots.', 'error');
                updateCounters();
                return;
            }
            clearErrors();
            isSubmitting = true;
            setLoading(true);
            $.ajax({
                url: $form.attr('action'),
                method: 'POST',
                data: $form.serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .done(function (response) {
                    showToast(response.message || 'Action ajoutée avec succès');
                    $form[0].reset();
                    $('#autre_container').hide();
                    $('#categorie').val('').trigger('change');

                    const modalEl = document.getElementById('action_modal');
                    const modal = bootstrap.Modal.getInstance(modalEl);

                    if (modal) modal.hide();

                    setTimeout(() => location.reload(), 500);
                })
                .fail(function (xhr) {

                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        showFieldErrors(xhr.responseJSON.errors);
                        showToast('Veuillez corriger les erreurs.', 'error');
                    } else {
                        showToast(xhr.responseJSON?.message || 'Erreur serveur.', 'error');
                    }
                })
                .always(function () {
                    isSubmitting = false;
                    setLoading(false);
                });
        });

    });
    //Archiver
    $(function () {
        const $modalEl = document.getElementById('deleteModal');
        const $modal = bootstrap.Modal.getOrCreateInstance($modalEl);

        const $form = $('#deleteForm');
        const $submitBtn = $form.find('button[type="submit"]');

        let actionUrl = null;
        let isSubmitting = false;

        function showToast(message, type = 'success') {
            if (window.showToast) {
                window.showToast(message, type);
                return;
            }

            Toastify({
                text: message,
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: type === 'success' ? "#28a745" : "#dc3545",
            }).showToast();
        }

        function setLoading(state) {
            $submitBtn.prop('disabled', state);

          
            $submitBtn.find('.indicator-label').toggle(!state);
            $submitBtn.find('.indicator-progress').toggle(state);
        }

        $(document).on('click', '.btn-archive', function () {
            actionUrl = $(this).data('action');
            $form.attr('action', actionUrl);
            $modal.show();
        });

        $form.on('submit', function (e) {
            e.preventDefault();

            if (isSubmitting) return;

            isSubmitting = true;
            setLoading(true);

            $.ajax({
                url: actionUrl,
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    _method: 'DELETE'
                },
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .done(function (response) {

                    showToast(response.message || 'Archivé avec succès', 'success');

                    $modal.hide();

                    setTimeout(() => location.reload(), 500);
                })
                .fail(function (xhr) {

                    showToast(
                        xhr.responseJSON?.message || 'Erreur lors de l’archivage',
                        'error'
                    );
                })
                .always(function () {

                    isSubmitting = false;
                    setLoading(false);
                });
        });

    });

    //Désarchiver
    $(function () {
        const $modalEl = document.getElementById('restoreModal');
        if (!$modalEl) return;
        const $modal = bootstrap.Modal.getOrCreateInstance($modalEl);
        const $form = $('#restoreForm');
        const $submitBtn = $form.find('button[type="submit"]');

        let actionUrl = null;
        let isSubmitting = false;

        function showToast(message, type = 'success') {
            if (window.showToast) {
                window.showToast(message, type);
                return;
            }

            Toastify({
                text: message,
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: type === 'success' ? "#28a745" : "#dc3545",
            }).showToast();
        }

        function setLoading(state) {
            $submitBtn.prop('disabled', state);
            $submitBtn.find('.indicator-label').toggle(!state);
            $submitBtn.find('.indicator-progress').toggle(state);
        }

        $(document).on('click', '.btn-restore', function () {
            actionUrl = $(this).data('action');
            $form.attr('action', actionUrl);
            $modal.show();
        });

        $form.on('submit', function (e) {
            e.preventDefault();
            if (isSubmitting) return;

            isSubmitting = true;
            setLoading(true);

            $.ajax({
                url: actionUrl,
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    _method: 'PATCH'
                },
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .done(function (response) {
                    showToast(response.message || 'Désarchivé avec succès', 'success');
                    $modal.hide();
                    setTimeout(() => location.reload(), 500);
                })
                .fail(function (xhr) {
                    showToast(
                        xhr.responseJSON?.message || 'Erreur lors du désarchivage',
                        'error'
                    );
                })
                .always(function () {
                    isSubmitting = false;
                    setLoading(false);
                });
        });
    });
    
    //Recherche...
    $(function () {
        const appareilsSearchUrl = @json(route('appareils.search'));
        const $searchInput = $('#searchInput');
        const $societeFilter = $('#societeFilter');
        const $filterForm = $('#filterForm');
        const $statusFilter = $('#statusFilter');
        const $entrepotFilter = $('#entrepotFilter');
        const $datapart = $('#datapart-container');

        let timer = null;
        let currentPage = 1;
        window.currentAppareilFilters = {
            search: ($searchInput.val() || '').trim(),
            societe: $societeFilter.length ? ($societeFilter.val() || '') : '',
            status: $statusFilter.length ? ($statusFilter.val() || '') : '',
            entrepot: $entrepotFilter.length ? ($entrepotFilter.val() || '') : '',
        };

        function showToast(message, type = 'success') {
            Toastify({
                text: message,
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: type === 'success' ? "#17a2b8" : "#dc3545",
            }).showToast();
        }

        function getFiltersFromInputs(page = 1) {
            return {
                search: ($searchInput.val() || '').trim(),
                societe: $societeFilter.length ? ($societeFilter.val() || '') : '',
                status: $statusFilter.length ? ($statusFilter.val() || '') : '',
                entrepot: $entrepotFilter.length ? ($entrepotFilter.val() || '') : '',
                page
            };
        }

        window.getCurrentAppareilFilters = function () {
            return { ...window.currentAppareilFilters };
        };

        function syncFilterUrl(filters) {
            const url = new URL(window.location.href);

            ['search', 'societe', 'status', 'entrepot'].forEach(function (key) {
                const value = filters[key];

                if (value === undefined || value === null || value === '') {
                    url.searchParams.delete(key);
                    return;
                }

                url.searchParams.set(key, value);
            });

            url.searchParams.delete('page');
            window.history.replaceState({}, '', url);
        }

        function fetchAppareils(page = 1) {
            const nextFilters = getFiltersFromInputs(page);

            $.ajax({
                url: appareilsSearchUrl,
                method: 'GET',
                data: nextFilters,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                beforeSend: function () {
                    $datapart.html(`<div class="text-center py-10">Chargement...</div>`);
                }
            })

                .done(function (response) {
                    $datapart.html(response.html || '');
                    currentPage = page;
                    window.currentAppareilFilters = {
                        search: nextFilters.search,
                        societe: nextFilters.societe,
                        status: nextFilters.status,
                        entrepot: nextFilters.entrepot,
                    };
                    syncFilterUrl(window.currentAppareilFilters);
                    if (window.KTMenu) {
                        KTMenu.createInstances();
                    }
                })
                .fail(function () {
                    showToast('Erreur lors du chargement', 'error');
                });
        }

  
        function debounceFetch() {
            clearTimeout(timer);
            timer = setTimeout(() => fetchAppareils(1), 400);
        }

        
        $searchInput.on('keyup', debounceFetch);
        $societeFilter.on('change', () => fetchAppareils(1));
        $statusFilter.on('change', () => fetchAppareils(1));
        $entrepotFilter.on('change', () => fetchAppareils(1));

        if ($filterForm.length) {
            $filterForm.on('submit', function (e) {
                e.preventDefault();
                fetchAppareils(1);
            });
        }

        $(document).on('click', '#datapart-container .pagination a', function (e) {
            e.preventDefault();
            const href = $(this).attr('href');
            if (!href || href === '#') return;
            const url = new URL(href, window.location.origin);
            const page = url.searchParams.get('page');
            if (!page) return;
            fetchAppareils(page);
        });

 

        $(document).on('click', '[data-bs-target="#kt_appareil_edit"]', function () {

            const $el = $(this);

            $('#edit_id').val($el.data('id'));
            $('#edit_nom').val($el.data('nom'));
            $('#edit_marque').val($el.data('marque'));
            $('#edit_type').val($el.data('type'));
            $('#edit_fournisseur').val($el.data('fournisseur'));
            $('#edit_numero_serie').val($el.data('numero_serie'));
            $('#edit_code_equipement').val($el.data('code_equipement'));
            $('#edit_designation').val($el.data('designation'));
            $('#edit_domaine_mesure').val($el.data('domaine_mesure'));
            $('#edit_plage_mesure').val($el.data('plage_mesure'));
            $('#edit_bon_commande').val($el.data('bon_commande'));
            $('#edit_laboratoire').val($el.data('laboratoire'));
            $('#edit_certificat_numero').val($el.data('certificat_numero'));
            $('#edit_date_certificat').val($el.data('date_certificat'));
            $('#edit_periodicite').val($el.data('periodicite'));
            $('#edit_date_reception').val($el.data('date_reception'));
            $('#edit_date_mise_service').val($el.data('date_mise_service'));
        });

        $(document).on('click', '[data-bs-target="#action_modal"]', function () {
            $('#action_appareil_id').val($(this).data('appareil-id'));
        });

    });

    //Chargement du bouton Export
    $(function () {
        const $form = $('#export_liste form');
        const $submitBtn = $('#export_submit');

        function startLoading() {
            $submitBtn.prop('disabled', true);
            $submitBtn.find('.indicator-label').hide();
            $submitBtn.find('.indicator-progress').show();
        }

        function stopLoading() {
            $submitBtn.prop('disabled', false);
            $submitBtn.find('.indicator-label').show();
            $submitBtn.find('.indicator-progress').hide();
        }

        function syncExportFilters() {
            const filters = window.getCurrentAppareilFilters
                ? window.getCurrentAppareilFilters()
                : {
                    search: '',
                    societe: '',
                    status: '',
                    entrepot: '',
                };

            $form.find('input[name="search"]').val(filters.search || '');
            $form.find('input[name="societe"]').val(filters.societe || '');
            $form.find('input[name="status"]').val(filters.status || '');
            $form.find('input[name="entrepot"]').val(filters.entrepot || '');
        }

        $('#export_liste').on('show.bs.modal', function () {
            syncExportFilters();
        });

        $form.on('submit', function () {
            syncExportFilters();
            startLoading();
            setTimeout(function () {
                stopLoading();
            }, 800);
        });
        $('#export_liste').on('hidden.bs.modal', function () {
            stopLoading();
        });

    });
</script>
