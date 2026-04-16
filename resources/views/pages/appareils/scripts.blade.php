<script>
    $(function () {

        const $form = $('#appareilForm');
        const $submitBtn = $('#appareil_submit');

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

        // ======================
        // FILE PREVIEW SYSTEM
        // ======================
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

        // ======================
        // SUBMIT AJAX
        // ======================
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

        // =====================
        // TOAST GLOBAL
        // =====================
        function showToast(message, type = 'success') {
            Toastify({
                text: message,
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: type === 'success' ? "#28a745" : "#dc3545",
            }).showToast();
        }

        // =====================
        // ERREURS
        // =====================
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

        // =====================
        // LOADING BUTTON
        // =====================
        function startLoading() {
            $submitBtn.prop('disabled', true);
            $submitBtn.data('old-text', $submitBtn.text());
            $submitBtn.text('Chargement...');
        }

        function stopLoading() {
            $submitBtn.prop('disabled', false);
            $submitBtn.text($submitBtn.data('old-text') || 'Mettre à jour');
        }

        // =====================
        // OUVERTURE MODAL
        // =====================
        $(document).on('click', '[data-bs-target="#kt_appareil_edit"]', function () {

            const $btn = $(this);
            appareilId = $btn.data('id');

            // champs simples
            $('#edit_nom').val($btn.data('nom'));
            $('#edit_marque').val($btn.data('marque'));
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

            // reset previews
            $('#edit_existing_photos').empty();
            $('#edit_existing_photos_inputs').empty();
            $('#edit_new_photos_preview').empty();
            $('#edit_photo_input').val('');

            // URL show
            const showUrlTemplate = @json(route('appareils.show', ['appareil' => '__ID__']));
            const showUrl = showUrlTemplate.replace('__ID__', appareilId);
            const storageBase = @json(asset('storage'));

            // charger photos existantes
            $.ajax({
                url: showUrl,
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            }).done(function (appareil) {

                const photos = Array.isArray(appareil?.photos) ? appareil.photos : [];

                const $wrap = $('#edit_existing_photos');
                const $inputs = $('#edit_existing_photos_inputs');

                if (!photos.length) {
                    $wrap.html('<div class="text-muted">Aucune photo</div>');
                    return;
                }

                photos.forEach((path, idx) => {

                    const inputId = `existing_photo_${appareilId}_${idx}`;
                    const src = `${storageBase}/${path}`;

                    $wrap.append(`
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

                    $inputs.append(`
                    <input type="hidden" id="${inputId}" name="existing_photos[]" value="${path}">
                `);
                });

            });

        });

        // =====================
        // SUPPRESSION PHOTO EXISTANTE
        // =====================
        $(document).on('click', '.js-remove-existing-photo', function () {
            const id = $(this).data('target');
            $('#' + id).remove();
            $(this).closest('.position-relative').remove();
        });

        // =====================
        // PREVIEW NOUVELLES PHOTOS
        // =====================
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

        // =====================
        // SUBMIT UPDATE
        // =====================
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
        });
        $form.on('submit', function (e) {
            console.log('envoyé');
            e.preventDefault();
            if (isSubmitting) return;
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

            // ⚠️ IMPORTANT : on manipule les spans, PAS le texte du bouton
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



    //Recherche...
    $(function () {
        const appareilsSearchUrl = @json(route('appareils.search'));
        const $searchInput = $('#searchInput');
        const $societeFilter = $('#societeFilter');
        const $tableBody = $('#appareilsTableBody');
        const $filterForm = $('#filterForm');
        const $paginationContainer = $('#paginationContainer');

        let timer = null;
        let currentPage = 1;

        function showToast(message, type = 'success') {
            Toastify({
                text: message,
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: type === 'success' ? "#17a2b8" : "#dc3545",
            }).showToast();
        }

        // ======================
        // TABLE RENDER
        // ======================
        function renderAppareilsTable(data) {

            if (!data || data.length === 0) {
                $tableBody.html(`
                <tr>
                    <td colspan="19" class="text-center">
                        Aucun appareil trouvé
                    </td>
                </tr>
            `);
                return;
            }

            let html = '';

            data.forEach(appareil => {

                // ======================
                // IMAGE
                // ======================
                let imageTd = '';

                if (appareil.photos && appareil.photos.length > 0) {
                    imageTd = `
                    <img src="/storage/${appareil.photos[0]}"
                        class="rounded-circle me-2"
                        width="40"
                        height="40"
                        style="object-fit: cover;">
                `;
                } else {
                    let initiale = (appareil.nom ?? '?').charAt(0).toUpperCase();

                    imageTd = `
                    <div class="rounded-circle bg-secondary me-2 d-flex align-items-center justify-content-center"
                         style="width:40px; height:40px; color:white;">
                        ${initiale}
                    </div>
                `;
                }

                // ======================
                // ACTIONS CONDITIONNELLES
                // ======================
                let actionsHtml = '';

                if (!window.userHasRoleTout) {

                    actionsHtml = `
                    <div class="menu-item px-3">
                        <a href="#"
                           data-bs-toggle="modal"
                           data-bs-target="#action_modal"
                           data-appareil-id="${appareil.id}"
                           class="menu-link px-3">
                            <i class="bi bi-plus-circle me-2 text-success"></i>
                            Ajouter une action
                        </a>
                    </div>

                    <div class="menu-item px-3">
                        <a href="#"
                           data-bs-toggle="modal"
                           data-bs-target="#kt_appareil_edit"
                           data-id="${appareil.id}"
                           data-nom="${appareil.nom ?? ''}"
                           data-marque="${appareil.marque ?? ''}"
                           data-type="${appareil.type ?? ''}"
                           data-fournisseur="${appareil.fournisseur ?? ''}"
                           data-numero_serie="${appareil.numero_serie ?? ''}"
                           data-code_equipement="${appareil.code_equipement ?? ''}"
                           data-designation="${appareil.designation ?? ''}"
                           data-domaine_mesure="${appareil.domaine_mesure ?? ''}"
                           data-plage_mesure="${appareil.plage_mesure ?? ''}"
                           data-bon_commande="${appareil.bon_commande ?? ''}"
                           data-laboratoire="${appareil.laboratoire ?? ''}"
                           data-certificat_numero="${appareil.certificat_numero ?? ''}"
                           data-date_certificat="${appareil.date_certificat ?? ''}"
                           data-periodicite="${appareil.periodicite ?? ''}"
                           data-date_reception="${appareil.date_reception ?? ''}"
                           data-date_mise_service="${appareil.date_mise_service ?? ''}"
                           class="menu-link px-3">
                            <i class="bi bi-pencil-square me-2 text-warning"></i>
                            Modifier
                        </a>
                    </div>

                    <div class="menu-item px-3">
                        <form method="POST" action="/appareils/${appareil.id}" class="archive-form">

                            <input type="hidden" name="_token" value="${window.csrf_token}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="button"
                                class="menu-link px-3 border-0 bg-transparent w-100 text-start btn-archive"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal"
                                data-action="/equipements/${appareil.id}">

                                <i class="bi bi-archive me-2 text-danger"></i>
                                Archiver
                            </button>

                        </form>
                    </div>
                `;
                }

                // ======================
                // FICHE URL
                // ======================
                let ficheUrl = window.routes.fiche.replace('__ID__', appareil.id);

                // ======================
                // ROW
                // ======================
                html += `
            <tr>

                <td class="d-flex align-items-center">
                    ${imageTd}
                </td>

                <td>${appareil.nom ?? '-'}</td>
                <td>${appareil.marque ?? '-'}</td>
                <td>${appareil.type ?? '-'}</td>
                <td>${appareil.numero_serie ?? '-'}</td>
                <td>${appareil.domaine_mesure ?? '-'}</td>
                <td>${appareil.code_equipement ?? '-'}</td>
                <td>${appareil.designation ?? '-'}</td>
                <td>${appareil.plage_mesure ?? '-'}</td>
                <td>${appareil.fournisseur ?? '-'}</td>
                <td>${appareil.bon_commande ?? '-'}</td>
                <td>${appareil.laboratoire ?? '-'}</td>
                <td>${appareil.certificat_numero ?? '-'}</td>
                <td>${appareil.date_certificat ?? '-'}</td>
                <td>${appareil.periodicite ?? '-'}</td>
                <td>${appareil.date_reception ?? '-'}</td>
                <td>${appareil.date_mise_service ?? '-'}</td>
                <td>${appareil.societe?.nom ?? '-'}</td>

                <td class="text-end">
                    <a href="#"
                       class="btn btn-light btn-active-light-primary btn-sm"
                       data-kt-menu-trigger="click"
                       data-kt-menu-placement="bottom-end">

                        Actions
                        <span class="svg-icon svg-icon-5 m-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                 viewBox="0 0 24 24" fill="none">
                                <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z"
                                      fill="black"/>
                            </svg>
                        </span>
                    </a>

                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 fw-bold fs-7 w-200px py-4"
                         data-kt-menu="true">

                        <div class="menu-item px-3">
                            <a href="${ficheUrl}" class="menu-link px-3">
                                <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                                Voir la fiche technique
                            </a>
                        </div>

                        ${actionsHtml}

                    </div>
                </td>

            </tr>
            `;
            });

            $tableBody.html(html);

            // REINIT METRONIC MENU
            if (window.KTMenu) {
                KTMenu.createInstances();
            }
        }

        // ======================
        // PAGINATION
        // ======================
        function renderAppareilsPagination(meta) {

            if (!meta || meta.last_page <= 1 || meta.total <= meta.per_page) {
                $paginationContainer.html('');
                return;
            }

            let html = `<ul class="pagination">`;

            meta.links.forEach(link => {

                let label = link.label;
                if (label.includes('Previous')) label = '«';
                if (label.includes('Next')) label = '»';

                let page = null;

                if (link.url) {
                    const url = new URL(link.url, window.location.origin);
                    page = url.searchParams.get('page');
                }

                html += `
                <li class="page-item ${link.active ? 'active' : ''} ${!link.url ? 'disabled' : ''}">
                    <a href="#" class="page-link" data-page="${page}">
                        ${label}
                    </a>
                </li>
            `;
            });

            html += `</ul>`;
            $paginationContainer.html(html);


        }


        // ======================
        // FETCH
        // ======================
        function fetchAppareils(page = 1) {

            currentPage = page;

            $.ajax({
                url: appareilsSearchUrl,
                method: 'GET',
                data: {
                    search: $searchInput.val().trim(),
                    societe: $societeFilter.val(),
                    page
                },
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                beforeSend: function () {
                    $tableBody.html(`<tr><td colspan="19" class="text-center">Chargement...</td></tr>`);
                }
            })

                .done(function (response) {
                    renderAppareilsTable(response.data);
                    renderAppareilsPagination(response);
                })
                .fail(function () {
                    showToast('Erreur lors du chargement', 'error');
                });
        }

        // ======================
        // DEBOUNCE
        // ======================
        function debounceFetch() {
            clearTimeout(timer);
            timer = setTimeout(() => fetchAppareils(1), 400);
        }

        // ======================
        // EVENTS
        // ======================
        $searchInput.on('keyup', debounceFetch);
        $societeFilter.on('change', () => fetchAppareils(1));

        if ($filterForm.length) {
            $filterForm.on('submit', function (e) {
                e.preventDefault();
                fetchAppareils(1);
            });
        }

        $(document).on('click', '.page-link', function (e) {
            e.preventDefault();

            const page = $(this).data('page');

            if (!page || page === "null" || page === "undefined") return;

            fetchAppareils(page);
        });

        // ======================
        // FIX MODALS (IMPORTANT)
        // ======================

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

        $form.on('submit', function () {

            // démarre loader immédiatement
            startLoading();

            // IMPORTANT :
            // on ne bloque pas le submit sinon le fichier ne télécharge pas

            // sécurité : réactiver après 5-10 sec (cas erreur ou download long)
            setTimeout(function () {
                stopLoading();
            }, 800);
        });

        // optionnel : reset quand modal se ferme
        $('#export_liste').on('hidden.bs.modal', function () {
            stopLoading();
        });

    });
</script>