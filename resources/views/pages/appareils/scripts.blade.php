<script>
    $(function () {

        const $form = $('#appareilForm');
        const $submitBtn = $form.find('button[type="submit"]');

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

            Object.keys(errors).forEach(function (field) {
                const messages = errors[field];

                let $field;
                if (field.indexOf('.') === -1) {
                    $field = $form.find('[name="' + field + '"]');
                }
                else {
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
        let filesArray = [];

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

        $form.on('submit', function (e) {
            e.preventDefault();
            clearErrors();

            $submitBtn.prop('disabled', true);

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
                    $submitBtn.prop('disabled', false);
                });
        });

    });

    //Modifier un appareil
    $(document).on('click', '[data-bs-target="#kt_appareil_edit"]', function () {
        const $btn = $(this);
        const id = $btn.data('id');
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

        $('#kt_appareil_edit_form').data('id', id);

        const $existingWrap = $('#edit_existing_photos');
        const $existingInputs = $('#edit_existing_photos_inputs');
        $existingWrap.empty();
        $existingInputs.empty();

        const showUrlTemplate = @json(route('appareils.show', ['appareil' => '__ID__']));
        const showUrl = showUrlTemplate.replace('__ID__', id);
        const storageBase = @json(asset('storage'));

        $.ajax({
            url: showUrl,
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        }).done(function (appareil) {
            const photos = Array.isArray(appareil?.photos) ? appareil.photos : [];
            if (!photos.length) {
                $existingWrap.append('<div class="text-muted">Aucune photo</div>');
                return;
            }

            photos.forEach((path, idx) => {
                const safeId = `existing_photo_${id}_${idx}`;
                const src = `${storageBase}/${path}`;

                const item = $(`
                    <div class="position-relative" style="width:120px;">
                        <img src="${src}" class="img-thumbnail" style="width:120px; height:120px; object-fit:cover;">
                        <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 js-remove-existing-photo" data-target="${safeId}">✕</button>
                    </div>
                `);

                $existingWrap.append(item);
                $existingInputs.append(`<input type="hidden" id="${safeId}" name="existing_photos[]" value="${path}">`);
            });
        });
    });

    $(document).on('click', '.js-remove-existing-photo', function () {
        const targetId = $(this).data('target');
        $('#' + targetId).remove();
        $(this).closest('div.position-relative').remove();
    });

    // Preview nouvelles photos dans le modal edit
    $('#edit_photo_input').on('change', function () {
        const $preview = $('#edit_new_photos_preview');
        $preview.empty();
        const files = Array.from(this.files || []);
        files.forEach(file => {
            const reader = new FileReader();
            reader.onload = function (e) {
                $preview.append(`
                    <img src="${e.target.result}" class="img-thumbnail" style="width:120px; height:120px; object-fit:cover;">
                `);
            };
            reader.readAsDataURL(file);
        });
    });

    $('#kt_appareil_edit_form').on('submit', function (e) {
        e.preventDefault();

        const id = $(this).data('id');
        const formData = new FormData(this);
        const updateUrlTemplate = @json(route('appareils.update', ['appareil' => '__ID__']));
        const updateUrl = updateUrlTemplate.replace('__ID__', id);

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
                Toastify({
                    text: response.message || "Appareil modifié avec succès",
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "#28a745",
                }).showToast();

                const modalEl = document.getElementById('kt_appareil_edit');
                const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                modal.hide();

                setTimeout(() => location.reload(), 500);
            })
            .fail(function (xhr) {
                if (xhr.status === 422) {
                    Toastify({
                        text: "Veuillez corriger les erreurs",
                        duration: 3000,
                        backgroundColor: "#dc3545",
                    }).showToast();
                } else {
                    Toastify({
                        text: "Erreur lors de la modification",
                        duration: 3000,
                        backgroundColor: "#dc3545",
                    }).showToast();
                }
            });
    });


    //Ajouter une action 
    $(function () {
        const $form = $('#action_modal_form');
        const $submitBtn = $form.find('button[type="submit"]');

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
            Object.keys(errors).forEach(function (field) {
                const messages = errors[field];
                const $field = $form.find('[name="' + field + '"]');

                if ($field.length) {
                    $field.addClass('is-invalid');
                    $field.after('<div class="invalid-feedback">' + messages[0] + '</div>');
                }
            });
        }
        $('#categorie').on('change', function () {
            if ($(this).val() === 'autre') {
                $('#autre_container').fadeIn(200);
            } else {
                $('#autre_container').fadeOut(200);
            }
        });
        $('#action_modal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const appareilId = button.data('appareil-id');

            $('#appareil_id').val(appareilId);
        });
        $form.on('submit', function (e) {
            e.preventDefault();

            clearErrors();
            $submitBtn.prop('disabled', true);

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
                    showToast(response.message || 'Action ajoutée avec succès', 'success');
                    $form[0].reset();
                    $('#autre_container').hide();

                    const modalEl = document.getElementById('action_modal');
                    const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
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
                    $submitBtn.prop('disabled', false);
                });
        });

    });
</script>