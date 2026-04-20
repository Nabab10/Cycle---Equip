<script>
    // AJOUTER UNE SOCIETE
    function showToastMessage(message, type = 'success') {
        Toastify({
            text: message,
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: type === 'success' ? "#28a745" : "#dc3545",
            close: true
        }).showToast();
    }

    $(function () {
        const $form = $('#societeForm');
        const $modalEl = $('#kt_modal_new_societe');
        const $submitBtn = $form.find('#societe_submit');

        function clearErrors() {
            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('.field-error').remove();
        }

        function showFieldErrors(errors) {
            $.each(errors, function (field, messages) {
                const $field = $form.find('[name="' + field + '"]');
                if ($field.length) {
                    $field.addClass('is-invalid');
                    $field.after(`<div class="text-danger mt-2 field-error">${messages[0]}</div>`);
                }
            });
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

        $form.on('submit', function (e) {
            e.preventDefault();
            if ($submitBtn.prop('disabled')) return;

            clearErrors();
            startLoading();

            const formData = new FormData(this);

            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json'
                },

                success: function (response) {
                    stopLoading();

                    showToastMessage(response.message || "Structure ajoutée avec succès");

                    const modal = bootstrap.Modal.getInstance($modalEl[0]);
                    if (modal) modal.hide();

                    $form[0].reset();

                    setTimeout(() => location.reload(), 500);
                },

                error: function (xhr) {
                    stopLoading();

                    if (xhr.status === 422) {
                        showFieldErrors(xhr.responseJSON.errors);
                        showToastMessage("Veuillez corriger les erreurs", "error");
                    } else {
                        showToastMessage("Erreur serveur", "error");
                    }
                }
            });
        });

    });



    //modiifer  UNE SOCIETE 
    $(function () {

        const $form = $('#editSocieteForm');
        const $modal = $('#kt_modal_edit_societe');
        const $submitBtn = $form.find('button[type="submit"]');

        function clearErrors() {
            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('.field-error').remove();
        }

        function showErrors(errors) {
            $.each(errors, function (field, messages) {
                const $field = $form.find('[name="' + field + '"]');
                if ($field.length) {
                    $field.addClass('is-invalid');
                    $field.after(`<div class="text-danger field-error mt-2">${messages[0]}</div>`);
                }
            });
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

        // OUVRIR MODAL
        $(document).on('click', '.open-edit-modal', function () {
            const id = $(this).data('id');
            const nom = $(this).data('nom');
            const adresse = $(this).data('adresse');
            const telephone = $(this).data('telephone');
            const logo = $(this).data('logo');

            $('#edit_id').val(id);
            $('#edit_nom').val(nom);
            $('#edit_adresse').val(adresse);
            $('#edit_telephone').val(telephone);
            $('#edit_logo').val('');

            if (logo) {
                $('#edit_logo_preview').html(`<img src="${logo}" width="70" class="rounded">`);
            } else {
                $('#edit_logo_preview').text('Pas de logo');
            }

            $form.attr('action', '/admin/societes/' + id);
        });
        // SUBMIT AJAX
        $form.on('submit', function (e) {
            e.preventDefault();

            clearErrors();
            startLoading();

            const formData = new FormData(this);

            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json'
                },

                success: function (res) {
                    stopLoading();

                    showToastMessage(res.message);

                    const modalInstance = bootstrap.Modal.getInstance($modal[0]);
                    if (modalInstance) modalInstance.hide();

                    setTimeout(() => location.reload(), 500);
                },

                error: function (xhr) {
                    stopLoading();

                    if (xhr.status === 422) {
                        showErrors(xhr.responseJSON.errors);
                        showToastMessage("Corrigez les erreurs", "error");
                    } else {
                        showToastMessage("Une erreur est survenue", "error");
                    }
                }
            });
        });

    });

    // ARCHIVER UNE SOCIETE
    $(function () {
        const $modalEl = document.getElementById('archiveSocieteModal');
        if (!$modalEl) return;

        const $modal = bootstrap.Modal.getOrCreateInstance($modalEl);
        const $form = $('#archiveSocieteForm');
        const $submitBtn = $form.find('button[type="submit"]');
        let actionUrl = null;
        let isSubmitting = false;

        function setLoading(state) {
            $submitBtn.prop('disabled', state);
            $submitBtn.find('.indicator-label').toggle(!state);
            $submitBtn.find('.indicator-progress').toggle(state);
        }

        $(document).on('click', '.btn-archive-societe', function () {
            actionUrl = $(this).data('action');
            $('#archiveSocieteName').text($(this).data('societe-nom') || 'selectionnee');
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
                    showToastMessage(response.message || 'Structure archivee avec succes');
                    $modal.hide();
                    setTimeout(() => location.reload(), 500);
                })
                .fail(function (xhr) {
                    showToastMessage(xhr.responseJSON?.message || 'Erreur lors de l\'archivage', 'error');
                })
                .always(function () {
                    isSubmitting = false;
                    setLoading(false);
                });
        });
    });

    // DESARCHIVER UNE SOCIETE
    $(function () {
        const $modalEl = document.getElementById('restoreSocieteModal');
        if (!$modalEl) return;

        const $modal = bootstrap.Modal.getOrCreateInstance($modalEl);
        const $form = $('#restoreSocieteForm');
        const $submitBtn = $form.find('button[type="submit"]');
        let actionUrl = null;
        let isSubmitting = false;

        function setLoading(state) {
            $submitBtn.prop('disabled', state);
            $submitBtn.find('.indicator-label').toggle(!state);
            $submitBtn.find('.indicator-progress').toggle(state);
        }

        $(document).on('click', '.btn-restore-societe', function () {
            actionUrl = $(this).data('action');
            $('#restoreSocieteName').text($(this).data('societe-nom') || 'selectionnee');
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
                    showToastMessage(response.message || 'Structure desarchivee avec succes');
                    $modal.hide();
                    setTimeout(() => location.reload(), 500);
                })
                .fail(function (xhr) {
                    showToastMessage(xhr.responseJSON?.message || 'Erreur lors du desarchivage', 'error');
                })
                .always(function () {
                    isSubmitting = false;
                    setLoading(false);
                });
        });
    });

    // ======================
    // RECHERCHE + PAGINATION
    // ======================
    $(function () {
        const societesSearchUrl = "{{ route('admin.search') }}";
        const $searchInput = $('#searchInput');
        const $datapart = $('#datapart-container');

        let timer = null;

        function showToast(message, type = 'success') {
            Toastify({
                text: message,
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: type === 'success' ? "#17a2b8" : "#dc3545",
            }).showToast();
        }

        // FETCH
        function fetchSocietes(page = 1) {
            const search = $searchInput.val().trim();

            $.ajax({
                url: societesSearchUrl,
                method: 'GET',
                data: { search, page },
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
                    if (window.KTMenu) {
                        KTMenu.createInstances();
                    }
                })
                .fail(function () {
                    showToast("Erreur de chargement", "error");
                });
        }

        function debounceFetch() {
            clearTimeout(timer);
            timer = setTimeout(() => fetchSocietes(1), 400);
        }

        $searchInput.on('keyup', debounceFetch);

        $(document).on('click', '#datapart-container .pagination a', function (e) {
            e.preventDefault();
            const href = $(this).attr('href');
            if (!href || href === '#') return;
            const url = new URL(href, window.location.origin);
            const page = url.searchParams.get('page');
            if (!page) return;
            fetchSocietes(page);
        });

    });


</script>
