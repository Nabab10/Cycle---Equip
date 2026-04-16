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
            const $field = $form.find('[name="' + field + '"]');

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
            const $field = $editForm.find('[name="' + field + '"]');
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
    const $searchInput = $('#searchInput');
    const $societeFilter = $('#societeFilter');
    const $tableBody = $('#appareilsTableBody');
    const $filterForm = $('#filterForm');
    const $paginationContainer = $('.mt-5'); // IMPORTANT

    let timer = null;
    let currentPage = 1;

    function showToast(message, type = 'success') {
        Toastify({
            text: message,
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: type === 'success' ? "#17a2b8" : "#dc3545",
        }).showToast();
    }

    // TABLE
    function renderTable(data) {
        let html = '';

        if (data.length > 0) {
            data.forEach(user => {

                let statusBadge = user.status == 1
                    ? `<span class="badge badge-light-success">Actif</span>`
                    : `<span class="badge badge-light-danger">Inactif</span>`;

                let actions = `
                    <div class="menu-item px-3">
                        <a class="menu-link px-3"
                           data-bs-toggle="modal"
                           data-bs-target="#modalDeleteUser"
                           data-id="${user.id}"
                           data-nom="${user.nom}"
                           data-status="${user.status}">
                           ${user.status == 1
                                ? `<i class="bi bi-person-x text-danger me-2"></i> Désactiver`
                                : `<i class="bi bi-person-check text-success me-2"></i> Activer`
                           }
                        </a>
                    </div>
                `;

                if (user.status == 1) {
                    actions = `
                        <div class="menu-item px-3">
                            <a class="menu-link px-3"
                               data-bs-toggle="modal"
                               data-bs-target="#modalResetPassword"
                               data-id="${user.id}"
                               data-nom="${user.nom}">
                               <i class="bi bi-key text-info me-2"></i>
                               Réinitialiser
                            </a>
                        </div>

                        <div class="menu-item px-3">
                            <a class="menu-link px-3"
                               data-bs-toggle="modal"
                               data-bs-target="#modalEditUser"
                               data-id="${user.id}"
                               data-nom="${user.nom}"
                               data-prenom="${user.prenom}"
                               data-email="${user.email}"
                               data-poste="${user.poste ?? ''}"
                               data-societe-id="${user.societe_id ?? ''}">
                               <i class="bi bi-pencil-square text-warning me-2"></i>
                               Modifier
                            </a>
                        </div>
                    ` + actions;
                }

                html += `
                <tr>
                    <td>${user.nom}</td>
                    <td>${user.prenom}</td>
                    <td>${user.email}</td>
                    <td>${user.poste ?? '-'}</td>
                    <td>${user.societe ? user.societe.nom : '-'}</td>
                    <td>${statusBadge}</td>
                    <td class="text-end">
                        <a href="#" class="btn btn-light btn-active-light-primary btn-sm"
                           data-kt-menu-trigger="click"
                           data-kt-menu-placement="bottom-end">
                            Actions
                        </a>
                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 fw-bold fs-7 w-150px py-4"
                             data-kt-menu="true">
                            ${actions}
                        </div>
                    </td>
                </tr>`;
            });
        } else {
            html = `
            <tr>
                <td colspan="7" class="text-center">
                    Aucun utilisateur trouvé
                </td>
            </tr>`;
        }

        $tableBody.html(html);
        KTMenu.createInstances();
    }

    // PAGINATION
   function renderPagination(meta) {

    //  PAS DE PAGINATION SI 1 SEULE PAGE
    if (!meta.links || meta.last_page <= 1) {
        $('#paginationContainer').html('');
        return;
    }

    let html = `<ul class="pagination">`;

    meta.links.forEach(link => {
        let label = link.label;

        if (label.includes('Previous')) label = '«';
        if (label.includes('Next')) label = '»';

        html += `
            <li class="page-item ${link.active ? 'active' : ''} ${!link.url ? 'disabled' : ''}">
                <a href="#" class="page-link"
                   data-page="${link.url ? new URL(link.url).searchParams.get('page') : ''}">
                    ${label}
                </a>
            </li>
        `;
    });

    html += `</ul>`;

    $('#paginationContainer').html(html);
}

    // Filtrage.....
    function fetchUsers(page = 1) {
        currentPage = page;

        const search = $searchInput.val().trim();
        const societe = $societeFilter.val();

        $.ajax({
            url: usersSearchUrl,
            method: 'GET',
            data: {
                search: search,
                societe: societe,
                page: page
            },
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            beforeSend: function () {
                $tableBody.html(`
                    <tr>
                        <td colspan="7" class="text-center">
                            Chargement...
                        </td>
                    </tr>
                `);
            }
        })
        .done(function (response) {
            renderTable(response.data);
            renderPagination(response);
        })
        .fail(function () {
            showToast('Erreur lors du chargement', 'error');
        });
    }

    // DEBOUNCE
    function debounceFetch() {
        clearTimeout(timer);
        timer = setTimeout(() => fetchUsers(1), 400); // reset page
    }

    // EVENTS

    $searchInput.on('keyup', debounceFetch);
    $societeFilter.on('change', () => fetchUsers(1));

    if ($filterForm.length) {
        $filterForm.on('submit', function (e) {
            e.preventDefault();
            fetchUsers(1);
        });
    }

    // CLICK PAGINATION (IMPORTANT)
    $(document).on('click', '.page-link', function (e) {
        e.preventDefault();

        const page = $(this).data('page');
        if (page) {
            fetchUsers(page);
        }
    });

});
</script>