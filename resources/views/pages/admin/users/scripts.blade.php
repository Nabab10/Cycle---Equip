<script>
    $(function () {
        const $form = $('#userForm');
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
                    showToast(response.message || 'Utilisateur ajouté avec succès', 'success');
                    $form[0].reset();
                    const modalInstance = bootstrap.Modal.getInstance(document.getElementById('kt_modal_new_user'));
                    if (modalInstance) modalInstance.hide();
                    setTimeout(() => location.reload(), 500);
                })
                .fail(function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        showFieldErrors(xhr.responseJSON.errors);
                        showToast('Veuillez corriger les erreurs du formulaire.', 'error');
                    } else {
                        showToast('Une erreur est survenue, veuillez réessayer.', 'error');
                    }
                })
                .always(function () {
                    $submitBtn.prop('disabled', false);
                });
        });
    });

    //Edit 
    $(function () {
        const $editForm = $('#editUserForm');
        const $editSubmitBtn = $editForm.find('button[type="submit"]');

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
            $editForm.find('.is-invalid').removeClass('is-invalid');
            $editForm.find('.invalid-feedback').remove();
        }

        function showFieldErrors(errors) {
            Object.keys(errors).forEach(function (field) {
                const messages = errors[field];
                const $field = $editForm.find('[name="' + field + '"]');
                if ($field.length) {
                    $field.addClass('is-invalid');
                    $field.after('<div class="invalid-feedback">' + messages[0] + '</div>');
                }
            });
        }

        $('#modalEditUser').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const id = button.data('id');
            const nom = button.data('nom');
            const prenom = button.data('prenom');
            const email = button.data('email');
            const poste = button.data('poste');
            const societeId = button.data('societe-id');

            const modal = $(this);
            modal.find('#edit_user_id').val(id);
            modal.find('#edit_user_nom').val(nom);
            modal.find('#edit_user_prenom').val(prenom);
            modal.find('#edit_user_email').val(email);
            modal.find('#edit_user_poste').val(poste);
            modal.find('#edit_user_societe').val(societeId).trigger('change');
        });

        $editForm.on('submit', function (e) {
            e.preventDefault();
            clearErrors();
            $editSubmitBtn.prop('disabled', true);

            const id = $editForm.find('#edit_user_id').val();
            const url = `/admin/utilisateurs/edit/${id}`;

            $.ajax({
                url: url,
                method: 'POST',
                data: $editForm.serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .done(function (response) {
                    showToast(response.message || 'Utilisateur modifié avec succès', 'success');
                    const modalEl = document.getElementById('modalEditUser');
                    const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                    modal.hide();
                    setTimeout(() => location.reload(), 500);
                })
                .fail(function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        showFieldErrors(xhr.responseJSON.errors);
                        showToast('Veuillez corriger les erreurs du formulaire.', 'error');
                    } else {
                        showToast('Une erreur est survenue, veuillez réessayer.', 'error');
                    }
                })
                .always(function () {
                    $editSubmitBtn.prop('disabled', false);
                });
        });
    });

    //Delete 
    $(function () {

        const $deleteForm = $('#deleteUserForm');
        const $submitBtn = $deleteForm.find('button[type="submit"]');
        let deleteId = null;
        let currentStatus = 1;

        function showToast(message, type = 'success') {
            Toastify({
                text: message,
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: type === 'success' ? "#28a745" : "#dc3545",
            }).showToast();
        }
       
        $('#modalDeleteUser').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            deleteId = button.data('id');
            const nom = button.data('nom');
            currentStatus = Number(button.data('status')) || 0;

            $('#delete_user_name').text(nom);
            const isActive = currentStatus === 1;

            $('#toggle_user_title').text(isActive ? 'Confirmer la désactivation' : 'Confirmer l\'activation');
            $('#toggle_user_message').html(
                (isActive ? 'Voulez-vous vraiment désactiver l\'utilisateur ' : 'Voulez-vous vraiment activer l\'utilisateur ')
                + '<strong>' + nom + '</strong> ?'
            );

            $submitBtn
                .text(isActive ? 'Désactiver' : 'Activer')
                .removeClass('btn-danger btn-success')
                .addClass(isActive ? 'btn-danger' : 'btn-success');
        });

        $deleteForm.on('submit', function (e) {
            e.preventDefault();
            if (!deleteId) return;

            $submitBtn.prop('disabled', true);
            const url = `/admin/utilisateurs/${deleteId}`;
            $.ajax({
                url: url,
                method: 'POST', 
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                },
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .done(function (response) {
                    showToast(response.message || 'Statut utilisateur mis à jour avec succès', 'success');
                    const modalEl = document.getElementById('modalDeleteUser');
                    const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                    modal.hide();
                   
                    setTimeout(() => location.reload(), 500);
                })
                .fail(function () {
                    showToast('Une erreur est survenue lors de la mise à jour du statut.', 'error');
                })
                .always(function () {
                    $submitBtn.prop('disabled', false);
                });
        });

    });

    //reset password
    $(function () {
    const $form = $('#resetPasswordForm');
    const $submitBtn = $form.find('button[type="submit"]');
    let userId = null;

    function showToast(message, type = 'success') {
        Toastify({
            text: message,
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: type === 'success' ? "#17a2b8" : "#dc3545",
        }).showToast();
    }

    $('#modalResetPassword').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        userId = button.data('id');
        const nom = button.data('nom');

        $('#reset_user_name').text(nom);
    });

    $form.on('submit', function (e) {
        e.preventDefault();

        if (!userId) return;

        $submitBtn.prop('disabled', true);
        const url = `/admin/utilisateurs/${userId}/reinitialiser-mot-de-passe`;
        $.ajax({
            url: url,
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .done(function (response) {
            showToast(response.message || 'Mot de passe réinitialisé avec succès', 'success');
            const modalEl = document.getElementById('modalResetPassword');
            const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
            modal.hide();
            setTimeout(() => location.reload(), 500);
        })
        .fail(function (xhr) {
            let message = 'Une erreur est survenue';

            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }

            showToast(message, 'error');
        })
        .always(function () {
            $submitBtn.prop('disabled', false);
        });
    });

});
</script>