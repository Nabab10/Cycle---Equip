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
                const $field = $form.find('[name="' + field + '"]');

                if ($field.length) {
                    $field.addClass('is-invalid');
                    $field.after('<div class="invalid-feedback">' + messages[0] + '</div>');
                }
            });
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
                    showToast(response.message || 'Appareil ajouté avec succès', 'success');

                    $form[0].reset();

                    const modalEl = document.getElementById('kt_modal_new_appareil');
                    const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                    modal.hide();

                    setTimeout(() => location.reload(), 500);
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
</script>