<script>
    $(function () {
        const $movementForm = $('#movementForm');
        const $movementModal = $('#modalAddMovement');
        const $movementSubmitBtn = $('#movementSubmitBtn');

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

        function clearErrors() {
            $movementForm.find('.is-invalid').removeClass('is-invalid');
            $movementForm.find('.invalid-feedback').remove();
        }

        function showFieldErrors(errors) {
            Object.keys(errors || {}).forEach(function (field) {
                const messages = errors[field];
                const $field = $movementForm.find('[name="' + field + '"]');

                if ($field.length) {
                    $field.addClass('is-invalid');

                    if (!$field.next('.invalid-feedback').length) {
                        $field.after('<div class="invalid-feedback">' + messages[0] + '</div>');
                    }
                }
            });
        }

        function setLoading(isLoading) {
            $movementSubmitBtn.prop('disabled', isLoading);
            $movementSubmitBtn.find('.indicator-label').toggle(!isLoading);
            $movementSubmitBtn.find('.indicator-progress').toggle(isLoading);
        }

        function cleanupModalArtifacts() {
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open').css({
                overflow: '',
                paddingRight: ''
            });
        }

        function resetMovementForm() {
            if (!$movementForm.length) return;

            clearErrors();
            $movementForm[0].reset();
            $movementForm.find('select').val('').trigger('change');
            setLoading(false);
        }

        function closeMovementModal(onClosed) {
            const modalEl = $movementModal.get(0);

            if (!modalEl) {
                if (typeof onClosed === 'function') {
                    onClosed();
                }
                return;
            }

            const modalInstance = bootstrap.Modal.getInstance(modalEl) || bootstrap.Modal.getOrCreateInstance(modalEl);
            let finalized = false;

            const finalize = function () {
                if (finalized) return;
                finalized = true;

                modalEl.classList.remove('show');
                modalEl.style.display = 'none';
                modalEl.setAttribute('aria-hidden', 'true');
                modalEl.removeAttribute('aria-modal');
                cleanupModalArtifacts();

                if (typeof onClosed === 'function') {
                    onClosed();
                }
            };

            $movementModal.off('hidden.bs.modal.movement').one('hidden.bs.modal.movement', finalize);

            try {
                modalInstance.hide();
            } catch (e) {
                finalize();
                return;
            }

            setTimeout(finalize, 450);
        }

        if ($movementForm.length) {
            $movementForm.on('submit', function (e) {
                e.preventDefault();
                clearErrors();
                setLoading(true);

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
                    closeMovementModal(function () {
                        window.location.reload();
                    });
                }).fail(function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        showFieldErrors(xhr.responseJSON.errors);
                        showValidationToasts(xhr.responseJSON.errors);
                        return;
                    }

                    showToast(xhr.responseJSON?.message || 'Erreur lors de l\'enregistrement', 'error');
                }).always(function () {
                    setLoading(false);
                });
            });

            $movementModal.on('hidden.bs.modal', function () {
                resetMovementForm();
                cleanupModalArtifacts();
            });
        }

        @if(session('success'))
            setTimeout(function () {
                showToast(@json(session('success')));
            }, 150);
        @endif

        @if(session('error'))
            setTimeout(function () {
                showToast(@json(session('error')), 'error');
            }, 150);
        @endif

        @if($errors->any())
            setTimeout(function () {
                showToast(@json($errors->first()), 'error');
            }, 150);
        @endif
    });
</script>
