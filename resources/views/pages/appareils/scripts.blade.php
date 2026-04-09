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