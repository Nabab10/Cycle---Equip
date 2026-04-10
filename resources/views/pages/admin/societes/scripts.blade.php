<script>
    //AJOUTER UNE SOCIETE 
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
        const $submitBtn = $form.find('button[type="submit"]');
        function showToast(message, type = 'success') {
            Toastify({
                text: message,
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: type === 'success' ? "#28a745" : "#dc3545",
                close: true
            }).showToast();
        }

        function clearErrors() {
            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('.field-error').remove();
        }

        function showFieldErrors(errors) {
            $.each(errors, function (field, messages) {
                const $field = $form.find('[name="' + field + '"]');
                if ($field.length) {
                    $field.addClass('is-invalid');
                    $field.after(
                        `<div class="text-danger mt-2 field-error">${messages[0]}</div>`
                    );
                }
            });
        }

        $form.on('submit', function (e) {
            e.preventDefault();
            clearErrors();
            $submitBtn.prop('disabled', true);
            const formData = new FormData($form[0]);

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
                    showToast(response.message || "Société ajoutée avec succès");
                    const modal = bootstrap.Modal.getInstance($modalEl[0]);
                    if (modal) modal.hide();
                    $form[0].reset();
                    setTimeout(() => {
                        location.reload();
                    }, 500);
                },
                error: function (xhr) {
                    $submitBtn.prop('disabled', false);
                    if (xhr.status === 422) {
                        showFieldErrors(xhr.responseJSON.errors);
                        showToast("Veuillez corriger les erreurs", "error");
                    } else {
                        showToast("Erreur serveur", "error");
                    }
                },
                complete: function () {
                    $submitBtn.prop('disabled', false);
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
                $field.addClass('is-invalid');
                $field.after(`<div class="text-danger field-error mt-2">${messages[0]}</div>`);
            });
        }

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
                $('#edit_logo_preview').html('<img src="' + logo + '" alt="Logo" width="70" class="rounded">');
            } else {
                $('#edit_logo_preview').text('Pas de logo');
            }

            $form.attr('action', '/admin/societes/' + id);
        });
        $form.on('submit', function (e) {
            e.preventDefault();

            clearErrors();
            $submitBtn.prop('disabled', true);
            const formData = new FormData($form[0]);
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

                    showToastMessage(res.message);

                    const modalInstance = bootstrap.Modal.getInstance($modal[0]);
                    modalInstance.hide();
                    setTimeout(() => {
                        location.reload();
                    }, 500);
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        showErrors(xhr.responseJSON.errors);
                        showToastMessage("Corrigez les erreurs", "error");
                    } else {
                        showToastMessage("Une erreur est survenue", "error");
                    }
                },
                complete: function () {
                    $submitBtn.prop('disabled', false);
                }
            });
        });

    });
</script>