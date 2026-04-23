<script>

    //Ajouter un user
    $(function () {

    const $form = $('#userForm');
    const $modal = $('#kt_modal_new_user');
    const $submitBtn = $form.find('#user_submit');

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
            const fieldName = field.indexOf('.') === -1 ? field : field.split('.')[0] + '[]';
            const $field = $form.find('[name="' + field + '"], [name="' + fieldName + '"]');

            if ($field.length) {
                $field.addClass('is-invalid');
                $field.after('<div class="invalid-feedback">' + messages[0] + '</div>');
            }
        });
    }

    // 🔥 LOADER START
    function startLoading() {
        $submitBtn.prop('disabled', true);
        $submitBtn.find('.indicator-label').hide();
        $submitBtn.find('.indicator-progress').show();
    }

    // 🔥 LOADER STOP
    function stopLoading() {
        $submitBtn.prop('disabled', false);
        $submitBtn.find('.indicator-label').show();
        $submitBtn.find('.indicator-progress').hide();
    }

    $form.on('submit', function (e) {
        e.preventDefault();

        // anti double submit
        if ($submitBtn.prop('disabled')) return;

        clearErrors();
        startLoading();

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
            stopLoading();

            showToast(response.message || 'Utilisateur ajouté avec succès', 'success');

            $form[0].reset();

            const modalInstance = bootstrap.Modal.getInstance($modal[0]);
            if (modalInstance) modalInstance.hide();

            setTimeout(() => location.reload(), 500);
        })

        .fail(function (xhr) {
            stopLoading();

            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                showFieldErrors(xhr.responseJSON.errors);
                showToast('Veuillez corriger les erreurs du formulaire.', 'error');
            } else {
                showToast('Une erreur est survenue, veuillez réessayer.', 'error');
            }
        });
    });

});

    //Edit 
    $(function () {

    const $editForm = $('#editUserForm');
    const $modal = $('#modalEditUser');
    const $submitBtn = $('#edit_user_submit');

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
        $.each(errors, function (field, messages) {
            const fieldName = field.indexOf('.') === -1 ? field : field.split('.')[0] + '[]';
            const $field = $editForm.find('[name="' + field + '"], [name="' + fieldName + '"]');
            if ($field.length) {
                $field.addClass('is-invalid');
                $field.after(`<div class="invalid-feedback">${messages[0]}</div>`);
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

    // ======================
    // FILL MODAL
    // ======================
    $('#modalEditUser').on('show.bs.modal', function (event) {

        const button = $(event.relatedTarget);

        $('#edit_user_id').val(button.data('id'));
        $('#edit_user_nom').val(button.data('nom'));
        $('#edit_user_prenom').val(button.data('prenom'));
        $('#edit_user_email').val(button.data('email'));
        $('#edit_user_poste').val(button.data('poste'));
        $('#edit_user_societe').val(button.data('societe-id')).trigger('change');

        let roles = button.data('roles') || [];
        if (typeof roles === 'string') {
            try {
                roles = JSON.parse(roles);
            } catch (e) {
                roles = roles ? [roles] : [];
            }
        }

        $('#edit_user_roles').val(Array.isArray(roles) ? roles : []).trigger('change');
    });

    // ======================
    // SUBMIT AJAX
    // ======================
    $editForm.on('submit', function (e) {
        e.preventDefault();

        clearErrors();
        startLoading();

        const id = $('#edit_user_id').val();

        $.ajax({
            url: `/admin/utilisateurs/edit/${id}`,
            method: 'POST',
            data: $editForm.serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            }
        })

        .done(function (response) {

            showToast(response.message || 'Utilisateur modifié avec succès');

            const modalInstance = bootstrap.Modal.getInstance($modal[0]);
            if (modalInstance) modalInstance.hide();

            setTimeout(() => location.reload(), 500);
        })

        .fail(function (xhr) {

            if (xhr.status === 422) {
                showFieldErrors(xhr.responseJSON.errors);
                showToast('Veuillez corriger les erreurs du formulaire.', 'error');
            } else {
                showToast('Une erreur est survenue.', 'error');
            }
        })

        .always(function () {
            stopLoading();
        });
    });

});

    //Delete 
    $(function () {

    const $deleteForm = $('#deleteUserForm');
    const $submitBtn = $('#toggleUserSubmitBtn');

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

    // ======================
    // OPEN MODAL
    // ======================
    $('#modalDeleteUser').on('show.bs.modal', function (event) {

        const button = $(event.relatedTarget);

        deleteId = button.data('id');
        const nom = button.data('nom');
        currentStatus = Number(button.data('status')) || 0;

        const isActive = currentStatus === 1;

        $('#delete_user_name').text(nom);

        $('#toggle_user_title').text(
            isActive ? 'Confirmer la désactivation' : 'Confirmer l\'activation'
        );

        $('#toggle_user_message').html(
            (isActive ? 'Voulez-vous vraiment désactiver l\'utilisateur ' : 'Voulez-vous vraiment activer l\'utilisateur ')
            + '<strong>' + nom + '</strong> ?'
        );

        $submitBtn
            .removeClass('btn-danger btn-success')
            .addClass(isActive ? 'btn-danger' : 'btn-success');

        $submitBtn.find('.indicator-label').text(
            isActive ? 'Désactiver' : 'Activer'
        );
    });

    // ======================
    // SUBMIT AJAX
    // ======================
    $deleteForm.on('submit', function (e) {
        e.preventDefault();

        if (!deleteId) return;

        startLoading();

        $.ajax({
            url: `/admin/utilisateurs/${deleteId}`,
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

            showToast(response.message || 'Statut utilisateur mis à jour avec succès');

            const modalEl = document.getElementById('modalDeleteUser');
            const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
            modal.hide();

            setTimeout(() => location.reload(), 500);
        })

        .fail(function () {
            showToast('Une erreur est survenue lors de la mise à jour du statut.', 'error');
        })

        .always(function () {
            stopLoading();
        });
    });

});

    //reset password
    $(function () {

    const $form = $('#resetPasswordForm');
    const $submitBtn = $('#resetPasswordSubmitBtn');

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

    // ======================
    // OPEN MODAL
    // ======================
    $('#modalResetPassword').on('show.bs.modal', function (event) {

        const button = $(event.relatedTarget);

        userId = button.data('id');
        const nom = button.data('nom');

        $('#reset_user_name').text(nom);
    });

    // ======================
    // SUBMIT AJAX
    // ======================
    $form.on('submit', function (e) {
        e.preventDefault();

        if (!userId) return;

        startLoading();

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

            showToast(response.message || 'Mot de passe réinitialisé avec succès');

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
            stopLoading();
        });
    });

});

//Recherche

$(function () {
    const usersSearchUrl = @json(route('admin.users.search'));
    const $searchForm = $('#searchForm');
    const $searchInput = $('#searchInput');
    const $societeFilter = $('#societeFilter');
    const $roleFilter = $('#roleFilter');
    const $datapart = $('#datapart-container');
    const $filterForm = $('#filterForm');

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

    function fetchUsers(page = 1) {
        $.ajax({
            url: usersSearchUrl,
            method: 'GET',
            data: {
                search: $searchInput.val().trim(),
                societe: $societeFilter.val(),
                role: $roleFilter.val(),
                page: page,
            },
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
            showToast('Erreur lors du chargement', 'error');
        });
    }

    // DEBOUNCE
    function debounceFetch() {
        clearTimeout(timer);
        timer = setTimeout(() => fetchUsers(1), 400);
    }

    function triggerSearch(page = 1) {
        clearTimeout(timer);
        fetchUsers(page);
    }

    // EVENTS

    $searchInput.on('input', debounceFetch);
    $societeFilter.on('change', () => triggerSearch(1));
    $roleFilter.on('change', () => triggerSearch(1));

    if ($searchForm.length) {
        $searchForm.on('submit', function (e) {
            e.preventDefault();
            triggerSearch(1);
        });
    }

    if ($filterForm.length) {
        $filterForm.on('submit', function (e) {
            e.preventDefault();
            triggerSearch(1);
        });
    }

    // CLICK PAGINATION (IMPORTANT)
    $(document).on('click', '#datapart-container .pagination a', function (e) {
        e.preventDefault();
        const href = $(this).attr('href');
        if (!href || href === '#') return;
        const url = new URL(href, window.location.origin);
        const page = url.searchParams.get('page');
        if (!page) return;
        triggerSearch(page);
    });

});
</script>
