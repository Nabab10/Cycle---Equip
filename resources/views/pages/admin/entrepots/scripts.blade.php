<script>
    $(function () {
        const listUrl = @json(route('admin.entrepots.search'));
        const $searchInput = $('#searchInput');
        const $container = $('#datapart-container');
        const $createForm = $('#entrepotCreateForm');
        const $editForm = $('#entrepotEditForm');
        const $archiveForm = $('#archiveEntrepotForm');
        const $restoreForm = $('#restoreEntrepotForm');
        const $createSubmitBtn = $createForm.find('button[type="submit"]');
        const $editSubmitBtn = $editForm.find('button[type="submit"]');
        const $archiveSubmitBtn = $archiveForm.find('button[type="submit"]');
        const $restoreSubmitBtn = $restoreForm.find('button[type="submit"]');
        let timer = null;

        function showToast(message, type = 'success') {
            Toastify({
                text: message,
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: type === 'success' ? "#28a745" : "#dc3545",
            }).showToast();
        }

        function getValidationMessages(errors, fallback = 'Veuillez corriger les erreurs.') {
            if (!errors || typeof errors !== 'object') {
                return [fallback];
            }

            const messages = Object.values(errors).flat().filter(Boolean);

            return messages.length ? messages : [fallback];
        }

        function showValidationToasts(errors) {
            getValidationMessages(errors).forEach(function (message, index) {
                setTimeout(function () {
                    showToast(message, 'error');
                }, index * 3200);
            });
        }

        function clearErrors($form) {
            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('.invalid-feedback').remove();
        }

        function setButtonLoading($button, isLoading, loadingText = 'Chargement...') {
            if (!$button || !$button.length) return;

            if (isLoading) {
                if ($button.find('.indicator-label').length && $button.find('.indicator-progress').length) {
                    $button.prop('disabled', true);
                    $button.find('.indicator-label').hide();
                    $button.find('.indicator-progress').show();
                    return;
                }

                if (!$button.data('original-html')) {
                    $button.data('original-html', $button.html());
                }

                $button.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm align-middle me-2"></span>' + loadingText
                );

                return;
            }

            $button.prop('disabled', false);

            if ($button.find('.indicator-label').length && $button.find('.indicator-progress').length) {
                $button.find('.indicator-label').show();
                $button.find('.indicator-progress').hide();
                return;
            }

            if ($button.data('original-html')) {
                $button.html($button.data('original-html'));
            }
        }

        function cleanupModalArtifacts() {
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open').css({
                overflow: '',
                paddingRight: ''
            });
        }

        function closeModal(modalId) {
            const modalEl = document.getElementById(modalId);
            if (!modalEl) return;

            try {
                bootstrap.Modal.getOrCreateInstance(modalEl).hide();
            } catch (e) {
                // noop
            }

            setTimeout(function () {
                modalEl.classList.remove('show');
                modalEl.style.display = 'none';
                modalEl.setAttribute('aria-hidden', 'true');
                modalEl.removeAttribute('aria-modal');
                cleanupModalArtifacts();
            }, 350);
        }

        function showFieldErrors($form, errors) {
            Object.keys(errors || {}).forEach(function (field) {
                const messages = errors[field];
                const $field = $form.find('[name="' + field + '"]');

                if ($field.length) {
                    $field.addClass('is-invalid');

                    if (!$field.next('.invalid-feedback').length) {
                        $field.after('<div class="invalid-feedback">' + messages[0] + '</div>');
                    }
                }
            });
        }

        function fetchEntrepots(page = 1) {
            $.ajax({
                url: listUrl,
                method: 'GET',
                data: { search: $searchInput.val().trim(), page },
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                beforeSend: function () {
                    $container.html('<div class="text-center py-10">Chargement...</div>');
                }
            }).done(function (res) {
                $container.html(res.html || '');
                if (window.KTMenu) {
                    KTMenu.createInstances();
                }
            }).fail(function () {
                showToast('Erreur de chargement', 'error');
            });
        }

        function debounceFetch() {
            clearTimeout(timer);
            timer = setTimeout(() => fetchEntrepots(1), 400);
        }

        $searchInput.on('keyup', debounceFetch);

        $('#entrepotCreateModal').on('show.bs.modal', function () {
            clearErrors($createForm);
            $createForm[0].reset();
        });

        $('#entrepotEditModal').on('show.bs.modal', function () {
            clearErrors($editForm);
        });

        $('#entrepotCreateModal, #entrepotEditModal, #archiveEntrepotModal, #restoreEntrepotModal').on('hidden.bs.modal', function () {
            cleanupModalArtifacts();
        });

        $(document).on('click', '#datapart-container .pagination a', function (e) {
            e.preventDefault();
            const href = $(this).attr('href');
            if (!href || href === '#') return;
            const url = new URL(href, window.location.origin);
            const page = url.searchParams.get('page');
            if (!page) return;
            fetchEntrepots(page);
        });

        $createForm.on('submit', function (e) {
            e.preventDefault();
            clearErrors($createForm);
            setButtonLoading($createSubmitBtn, true, 'Enregistrement...');

            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: $(this).serialize(),
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            }).done(function (res) {
                showToast(res.message || 'Entrepot ajoute');
                closeModal('entrepotCreateModal');
                $createForm[0].reset();
                fetchEntrepots(1);
            }).fail(function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    showFieldErrors($createForm, xhr.responseJSON.errors);
                    showValidationToasts(xhr.responseJSON.errors);
                    return;
                }

                showToast(xhr.responseJSON?.message || 'Erreur', 'error');
            }).always(function () {
                setButtonLoading($createSubmitBtn, false);
            });
        });

        $(document).on('click', '.open-edit-entrepot', function () {
            const $btn = $(this);
            const id = $btn.data('id');

            clearErrors($editForm);
            $('#edit_entrepot_id').val(id);
            $('#edit_societe_id').val($btn.data('societe-id')).trigger('change');
            $('#edit_nom').val($btn.data('nom'));
            $('#entrepotEditForm').attr('action', `/admin/entrepots/${id}`);
        });

        $editForm.on('submit', function (e) {
            e.preventDefault();
            clearErrors($editForm);
            setButtonLoading($editSubmitBtn, true, 'Mise a jour...');

            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: $(this).serialize(),
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            }).done(function (res) {
                showToast(res.message || 'Entrepot modifie');
                closeModal('entrepotEditModal');
                fetchEntrepots(1);
            }).fail(function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    showFieldErrors($editForm, xhr.responseJSON.errors);
                    showValidationToasts(xhr.responseJSON.errors);
                    return;
                }

                showToast(xhr.responseJSON?.message || 'Erreur', 'error');
            }).always(function () {
                setButtonLoading($editSubmitBtn, false);
            });
        });

        $(document).on('click', '.btn-archive-entrepot', function () {
            const $btn = $(this);
            $('#archiveEntrepotName').text($btn.data('entrepot-nom') || 'selectionne');
            $archiveForm.attr('action', $btn.data('action'));
        });

        $archiveForm.on('submit', function (e) {
            e.preventDefault();
            setButtonLoading($archiveSubmitBtn, true);

            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: {
                    _method: 'DELETE',
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            }).done(function (res) {
                showToast(res.message || 'Entrepot archive');
                closeModal('archiveEntrepotModal');
                fetchEntrepots(1);
            }).fail(function (xhr) {
                showToast(xhr.responseJSON?.message || 'Erreur lors de l\'archivage', 'error');
            }).always(function () {
                setButtonLoading($archiveSubmitBtn, false);
            });
        });

        $(document).on('click', '.btn-restore-entrepot', function () {
            const $btn = $(this);
            $('#restoreEntrepotName').text($btn.data('entrepot-nom') || 'selectionne');
            $restoreForm.attr('action', $btn.data('action'));
        });

        $restoreForm.on('submit', function (e) {
            e.preventDefault();
            setButtonLoading($restoreSubmitBtn, true);

            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: {
                    _method: 'PATCH',
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            }).done(function (res) {
                showToast(res.message || 'Entrepot desarchive');
                closeModal('restoreEntrepotModal');
                fetchEntrepots(1);
            }).fail(function (xhr) {
                showToast(xhr.responseJSON?.message || 'Erreur lors du desarchivage', 'error');
            }).always(function () {
                setButtonLoading($restoreSubmitBtn, false);
            });
        });
    });
</script>
