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

    $(function () {

    const societesSearchUrl = "{{ route('admin.search') }}";

    const $searchInput = $('#searchInput');
    const $tableBody = $('#societesTableBody');
    const $paginationContainer = $('#paginationContainer');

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

    // TABLE
    function renderTable(data) {
    let html = '';

    if (data.data.length > 0) {
        data.data.forEach(societe => {

            html += `
            <tr class="odd">
                <td>
                    <div class="symbol symbol-circle symbol-50px overflow-hidden">
                        <div class="symbol-label">
                            ${societe.logo
                                ? `<img src="/storage/${societe.logo}" alt="Logo" width="50">`
                                : `<span class="text-muted fs-8">Pas de logo</span>`
                            }
                        </div>
                    </div>
                </td>

                <td>${societe.nom}</td>
                <td>${societe.adresse}</td>
                <td>${societe.telephone}</td>

                <td class="text-end">

                    <a href="#"
                       class="btn btn-light btn-active-light-primary btn-sm"
                       data-kt-menu-trigger="click"
                       data-kt-menu-placement="bottom-end">
                        Actions
                        <span class="svg-icon svg-icon-5 m-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none">
                                <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z"
                                    fill="black"/>
                            </svg>
                        </span>
                    </a>

                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4"
                        data-kt-menu="true">

                        <div class="menu-item px-3">
                            <a href="/admin/societes/${societe.id}"
                               class="menu-link px-3 d-flex align-items-center gap-2">
                                <i class="bi bi-eye text-info"></i>
                                <span>Détails</span>
                            </a>
                        </div>

                        <div class="menu-item px-3">
                            <a href="#"
                               class="menu-link px-3 open-edit-modal"
                               data-bs-toggle="modal"
                               data-bs-target="#kt_modal_edit_societe"
                               data-id="${societe.id}"
                               data-nom="${societe.nom}"
                               data-adresse="${societe.adresse}"
                               data-telephone="${societe.telephone}"
                               data-logo="${societe.logo ? '/storage/' + societe.logo : ''}">
                                <i class="bi bi-pencil-square text-warning me-2"></i>
                                <span>Modifier</span>
                            </a>
                        </div>

                    </div>
                </td>
            </tr>`;
        });
    } else {
        html = `
        <tr>
            <td colspan="5" class="text-center">Aucune société trouvée</td>
        </tr>`;
    }

    $tableBody.html(html);

    // 👇 IMPORTANT: réinitialiser le menu Metronic
    if (window.KTMenu) {
        KTMenu.createInstances();
    }
}

    // PAGINATION
    function renderPagination(meta) {
        if (!meta.links || meta.last_page <= 1) {
            $paginationContainer.html('');
            return;
        }

        let html = `<ul class="pagination">`;

        meta.links.forEach(link => {
            let label = link.label;

            if (label.includes('Previous')) label = '«';
            if (label.includes('Next')) label = '»';

            html += `
                <li class="page-item ${link.active ? 'active' : ''} ${!link.url ? 'disabled' : ''}">
                    <a href="#" class="page-link" data-page="${link.url ? new URL(link.url).searchParams.get('page') : ''}">
                        ${label}
                    </a>
                </li>
            `;
        });

        html += `</ul>`;
        $paginationContainer.html(html);
    }

    // FETCH
    function fetchSocietes(page = 1) {

        const search = $searchInput.val();

        $.ajax({
            url: societesSearchUrl,
            method: 'GET',
            data: {
                search: search,
                page: page
            },
            beforeSend: function () {
                $tableBody.html(`
                    <tr>
                        <td colspan="5" class="text-center">Chargement...</td>
                    </tr>
                `);
            }
        })
        .done(function (response) {
            renderTable(response);
            renderPagination(response);
        })
        .fail(function () {
            showToast("Erreur de chargement", "error");
        });
    }

    // DEBOUNCE
    function debounceFetch() {
        clearTimeout(timer);
        timer = setTimeout(() => fetchSocietes(1), 400);
    }

    // EVENTS
    $searchInput.on('keyup', debounceFetch);

    $(document).on('click', '.page-link', function (e) {
        e.preventDefault();

        const page = $(this).data('page');
        if (page) fetchSocietes(page);
    });

});
</script>