<script>
$(function () {

    const url = @json(route('fiches.datapart.searchAction', $appareil->id));

    const $search = $('#searchAction');
    const $period = $('#kt_filter_year');
    const $tableBody = $('#kt_profile_overview_table tbody');
    const $pagination = $('#actionsPagination');

    let timer = null;

    function fetchActions(page = 1) {

        $.ajax({
            url: url,
            method: 'GET',
            data: {
                search: $search.val(),
                period: $period.val(),
                page: page
            },
            beforeSend: function () {
                $tableBody.html(`
                    <tr>
                        <td colspan="4" class="text-center">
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
        .fail(function (xhr) {
            console.log(xhr.responseText);
            alert('Erreur chargement des actions');
        });
    }

    // 🟢 FORMAT DATE SIMPLE
    function formatDate(dateString) {
        if (!dateString) return '-';

        const date = new Date(dateString);

        return date.toLocaleDateString('fr-FR', {
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        });
    }

    // 🟢 FORMAT DATE + HEURE
    function formatDateTime(dateString) {
        if (!dateString) return '-';

        const date = new Date(dateString);

        return date.toLocaleDateString('fr-FR', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    function renderTable(actions) {

        let html = '';

        if (!actions.length) {
            html = `
                <tr>
                    <td colspan="4" class="text-center">
                        Aucune action trouvée
                    </td>
                </tr>
            `;
        } else {

            actions.forEach(action => {

                html += `
                    <tr>
                        <td>${formatDate(action.date_action)}</td>
                        <td>${formatDateTime(action.created_at)}</td>
                        <td>
                            <span class="badge badge-light-primary">
                                ${action.categorie}
                            </span>
                        </td>
                        <td>${action.description ?? 'Aucune description'}</td>
                    </tr>
                `;
            });
        }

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
                    <a href="#" class="page-link"
                       data-page="${link.url ? new URL(link.url).searchParams.get('page') : ''}">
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
        timer = setTimeout(() => fetchActions(1), 400);
    }

    // EVENTS
    $search.on('keyup', debounceSearch);
    $period.on('change', () => fetchActions(1));

    $(document).on('click', '.pagination .page-link', function (e) {
        e.preventDefault();

        const page = $(this).data('page');
        if (page) fetchActions(page);
    });

});



$(function () {

    const $btn = $('#downloadFicheBtn');
    const url = $('#download_url').val();

    let isLoading = false;

    function setLoading(state) {
        $btn.prop('disabled', state);

        $btn.find('.indicator-label').toggle(!state);
        $btn.find('.indicator-progress').toggle(state);
    }

    function showToast(message, type = 'success') {
        Toastify({
            text: message,
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: type === 'success' ? "#28a745" : "#dc3545",
        }).showToast();
    }

    $btn.on('click', function () {

        if (isLoading) return;

        isLoading = true;
        setLoading(true);

        //  création d'un iframe invisible pour download
        const iframe = document.createElement('iframe');
        iframe.style.display = 'none';
        iframe.src = url;

        document.body.appendChild(iframe);

        // fallback reset après 2 sec
        setTimeout(() => {

            setLoading(false);
            isLoading = false;

            // showToast('Téléchargement lancé', 'success');

            document.body.removeChild(iframe);

        }, 2000);
    });

});
</script>