<script>
    $(function () {
        const searchUrl = @json(route('consommables.search'));
        const $datapart = $('#datapart-container');
        const $search = $('#cons-search');
        const $from = $('#cons-date-from');
        const $to = $('#cons-date-to');
        const $entrepot = $('select[name="entrepot"]');
        const $critical = $('#cons-critical');
        const $createForm = $('#consommableCreateForm');
        const $editForm = $('#consommableEditForm');
        const $createSubmitBtn = $createForm.find('button[type="submit"]');
        const $editSubmitBtn = $editForm.find('button[type="submit"]');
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
                if (!$button.data('original-html')) {
                    $button.data('original-html', $button.html());
                }

                $button.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm align-middle me-2"></span>' + loadingText
                );

                return;
            }
            $button.prop('disabled', false);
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

        function filters(page = 1) {
            return {
                search: $search.val().trim(),
                date_from: $from.val(),
                date_to: $to.val(),
                entrepot: $entrepot.val(),
                critical: $critical.is(':checked') ? 1 : 0,
                page: page
            };
        }

        function fetchConsommables(page = 1) {
            $.ajax({
                url: searchUrl,
                method: 'GET',
                data: filters(page),
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                beforeSend: function () {
                    $datapart.html('<div class="text-center py-10">Chargement...</div>');
                }
            }).done(function (res) {
                $datapart.html(res.html || '');
                if (window.KTMenu) {
                    KTMenu.createInstances();
                }
            }).fail(function () {
                showToast('Erreur de chargement', 'error');
            });
        }

        function debounceFetch() {
            clearTimeout(timer);
            timer = setTimeout(() => fetchConsommables(1), 400);
        }

        $search.on('keyup', debounceFetch);
        $from.on('change', () => fetchConsommables(1));
        $to.on('change', () => fetchConsommables(1));
        $entrepot.on('change', () => fetchConsommables(1));
        $critical.on('change', () => fetchConsommables(1));
        $('#cons-apply-filter').on('click', () => fetchConsommables(1));

        $('#modalAddConsommable').on('show.bs.modal', function () {
            clearErrors($createForm);
        });

        $('#modalAddConsommable, #modalEditConsommable').on('hidden.bs.modal', function () {
            cleanupModalArtifacts();
        });

        $('#modalEditConsommable').on('show.bs.modal', function () {
            clearErrors($editForm);
        });

        $(document).on('click', '#datapart-container .pagination a', function (e) {
            e.preventDefault();
            const href = $(this).attr('href');
            if (!href || href === '#') return;
            const page = new URL(href, window.location.origin).searchParams.get('page');
            if (!page) return;
            fetchConsommables(page);
        });

        $('#consommableCreateForm').on('submit', function (e) {
        e.preventDefault();
        clearErrors($createForm);
        setButtonLoading($createSubmitBtn, true, 'Enregistrement...');

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize(),
            headers: { 
                'X-Requested-With': 'XMLHttpRequest', 
                'Accept': 'application/json' 
            }
        }).done(function (res) {

            showToast(res.message || 'Consommable enregistre');

            closeModal('modalAddConsommable');

            $('#consommableCreateForm')[0].reset();

            // Recharge la page
            setTimeout(() => {
                location.reload();
            }, 500);

        }).fail(function (xhr) {

            if (xhr.status === 422 && xhr.responseJSON?.errors) {
                showFieldErrors($createForm, xhr.responseJSON.errors);
                showValidationToasts(xhr.responseJSON.errors);
                return;
            }

            showToast(
                xhr.responseJSON?.message || 
                'Erreur lors de l\'enregistrement',
                'error'
            );

        }).always(function () {
            setButtonLoading($createSubmitBtn, false);
        });
    });

        $(document).on('click', '.open-edit-consommable', function () {
            const $btn = $(this);
            const id = $btn.data('id');
            clearErrors($editForm);
            $('#edit_nom').val($btn.data('nom'));
            $('#edit_unite').val($btn.data('unite'));
            $('#edit_date_enregistrement').val($btn.data('date_enregistrement'));
            $('#consommableEditForm').attr('action', `/consommables/${id}`);
            $('#edit_entrepot').val($btn.data('entrepot')).trigger('change');
        });

        $('#consommableEditForm').on('submit', function (e) {
            e.preventDefault();
            clearErrors($editForm);
            setButtonLoading($editSubmitBtn, true, 'Mise a jour...');
            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: $(this).serialize(),
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            }).done(function (res) {
                showToast(res.message || 'Consommable modifie');
                closeModal('modalEditConsommable');
                setTimeout(() => {
                    location.reload();
                }, 500);

            }).fail(function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    showFieldErrors($editForm, xhr.responseJSON.errors);
                    showValidationToasts(xhr.responseJSON.errors);
                    return;
                }

                showToast(xhr.responseJSON?.message || 'Erreur lors de la modification', 'error');
            }).always(function () {
                setButtonLoading($editSubmitBtn, false);
            });
        });

        $(document).on('click', '.delete-consommable', function () {
            const id = $(this).data('id');
            if (!confirm('Supprimer ce consommable ?')) return;
            const $button = $(this);
            setButtonLoading($button, true, 'Suppression...');
            $.ajax({
                url: `/consommables/${id}`,
                method: 'POST',
                data: { _method: 'DELETE', _token: $('meta[name="csrf-token"]').attr('content') },
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            }).done(function (res) {
                showToast(res.message || 'Consommable supprime');
                fetchConsommables(1);
            }).fail(function (xhr) {
                showToast(xhr.responseJSON?.message || 'Erreur lors de la suppression', 'error');
                setButtonLoading($button, false);
            });
        });

        // Movement modal handling
        $(function () {
            const $movementForm = $('#movementForm');
            const $movementSubmitBtn = $('#movementSubmitBtn');

            if ($movementForm.length) {
                $movementForm.on('submit', function (e) {
                    e.preventDefault();
                    
                    const $submitBtn = $movementSubmitBtn.find('.indicator-label');
                    const $progressBtn = $movementSubmitBtn.find('.indicator-progress');
                    
                    // Show loading state
                    $submitBtn.hide();
                    $progressBtn.show();
                    $movementSubmitBtn.prop('disabled', true);

                    $.ajax({
                        url: $movementForm.attr('action'),
                        method: 'POST',
                        data: $movementForm.serialize(),
                        headers: { 
                            'X-Requested-With': 'XMLHttpRequest', 
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    }).done(function (res) {
                        showToast(res.message || 'Mouvement enregistre avec succes');
                        
                        // Close modal
                        const modalEl = document.getElementById('modalAddMovement');
                        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                        modal.hide();
                        
                        // Reset form
                        $movementForm[0].reset();
                        
                        // Reload page to show updated movements
                        setTimeout(() => location.reload(), 500);
                    }).fail(function (xhr) {
                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            // Show validation errors
                            const errors = xhr.responseJSON.errors;
                            let errorMessages = [];
                            
                            Object.keys(errors).forEach(function (field) {
                                errorMessages = errorMessages.concat(errors[field]);
                            });
                            
                            errorMessages.forEach(function (message, index) {
                                setTimeout(function () {
                                    showToast(message, 'error');
                                }, index * 3200);
                            });
                        } else {
                            showToast(xhr.responseJSON?.message || 'Erreur lors de l\'enregistrement', 'error');
                        }
                    }).always(function () {
                        // Reset button state
                        $submitBtn.show();
                        $progressBtn.hide();
                        $movementSubmitBtn.prop('disabled', false);
                    });
                });

                // Reset form when modal is hidden
                $('#modalAddMovement').on('hidden.bs.modal', function () {
                    $movementForm[0].reset();
                    $submitBtn.show();
                    $progressBtn.hide();
                    $movementSubmitBtn.prop('disabled', false);
                });
            }
        });
    });
</script>
