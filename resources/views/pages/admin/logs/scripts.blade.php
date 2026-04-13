<script>

$(function () {

    const logsSearchUrl = @json(route('admin.logs.search'));

    const $searchInput = $('#searchInput');
    const $logFilter = $('#logFilter');
    const $tableBody = $('#logsTableBody');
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

    // 🔥 FORMAT DATE (comme Blade)
    function formatDate(dateString) {
        if (!dateString) return '-';

        const date = new Date(dateString);

        return date.toLocaleDateString('fr-FR', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        }).replace(',', ' à');
    }

    function renderTable(data) {

        let html = '';

        if (data.length > 0) {
            data.forEach(log => {

                html += `
                    <tr>
                        <td>${log.nom ?? '-'}</td>
                        <td>${log.prenom ?? '-'}</td>

                        <td>
                            <div class="${log.badge_class ?? 'badge badge-light'}">
                                ${log.action ?? '-'}
                            </div>
                        </td>

                        <td>${log.societe ?? '-'}</td>

                        <td>${log.formatted_date ?? formatDate(log.created_at)}</td>
                    </tr>
                `;
            });
        } else {
            html = `
                <tr>
                    <td colspan="5" class="text-center text-muted py-5">
                        Aucun log trouvé
                    </td>
                </tr>
            `;
        }

        $tableBody.html(html);
    }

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
                    <a href="#" class="page-link"
                       data-page="${link.url ? new URL(link.url).searchParams.get('page') : ''}">
                        ${label}
                    </a>
                </li>
            `;
        });

        html += `</ul>`;

        $paginationContainer.html(html);
    }

    function fetchLogs(page = 1) {

        const search = $searchInput.val().trim();
        const log = $logFilter.val();

        $.ajax({
            url: logsSearchUrl,
            method: 'GET',
            data: {
                search,
                log,
                page
            },
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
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
        .done(function (response) {
            renderTable(response.data);
            renderPagination(response);
        })
        .fail(function () {
            showToast('Erreur lors du chargement', 'error');
        });
    }

    function debounceFetch() {
        clearTimeout(timer);
        timer = setTimeout(() => fetchLogs(1), 400);
    }

    // EVENTS
    $searchInput.on('keyup', debounceFetch);
    $logFilter.on('change', () => fetchLogs(1));

    $(document).on('click', '.page-link', function (e) {
        e.preventDefault();

        const page = $(this).data('page');
        if (page) {
            fetchLogs(page);
        }
    });

    // 🚀 CHARGEMENT INITIAL
    fetchLogs(1);

});

</script>