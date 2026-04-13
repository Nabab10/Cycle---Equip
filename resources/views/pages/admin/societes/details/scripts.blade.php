<script>
    $(function () {

    const url = @json(route('admin.societes.details.searchDetails', $societe->id));

    const $search = $('#searchDetails');
    const $status = $('#kt_filter_year');
    const $tableBody = $('#societeUsersTableBody');
    const $pagination = $('#societePagination');

    let timer = null;
    let currentPage = 1;

    function fetchUsers(page = 1) {
        currentPage = page;

        $.ajax({
            url: url,
            method: 'GET',
            data: {
                search: $search.val(),
                status: $status.val(),
                page: page
            },
            beforeSend: function () {
                $tableBody.html(`
                    <tr>
                        <td colspan="5" class="text-center">
                            Chargement...
                        </td>
                    </tr>
                `);
            }
        })
        .done(function (res) {
            renderTable(res.data);
            renderPagination(res);
        })
        .fail(function () {
            alert('Erreur chargement');
        });
    }

    function renderTable(users) {
        let html = '';

        if (!users.length) {
            $tableBody.html(`
                <tr>
                    <td colspan="5" class="text-center">
                        Aucun utilisateur trouvé
                    </td>
                </tr>
            `);
            return;
        }

        users.forEach(user => {

            let status = user.status == 1
                ? `<span class="badge badge-light-success">Actif</span>`
                : `<span class="badge badge-light-danger">Inactif</span>`;

            html += `
                <tr>
                    <td>${user.nom}</td>
                    <td>${user.prenom}</td>
                    <td>${user.email}</td>
                    <td>${user.poste ?? '-'}</td>
                    <td>${status}</td>
                </tr>
            `;
        });

        $tableBody.html(html);
    }

    function renderPagination(meta) {

        if (!meta.links || meta.last_page <= 1) {
            $pagination.html('');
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

        $pagination.html(html);
    }

    function debounceSearch() {
        clearTimeout(timer);
        timer = setTimeout(() => fetchUsers(1), 400);
    }

    // EVENTS
    $search.on('keyup', debounceSearch);
    $status.on('change', () => fetchUsers(1));

    $(document).on('click', '#societePagination .page-link', function (e) {
        e.preventDefault();

        const page = $(this).data('page');
        if (page) fetchUsers(page);
    });

});
</script>