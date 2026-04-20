<script>
    $(function () {
        const rolesSearchUrl = @json(route('admin.roles.search'));
        const $searchInput = $('#searchInput');
        const $datapart = $('#datapart-container');

        let timer = null;

        function showToast(message, type = 'success') {
            if (window.Toastify) {
                Toastify({
                    text: message,
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: type === 'success' ? "#17a2b8" : "#dc3545",
                }).showToast();
            }
        }

        function fetchRoles(page = 1) {
            const search = $searchInput.val().trim();

            $.ajax({
                url: rolesSearchUrl,
                method: 'GET',
                data: { search, page },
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
                    showToast("Erreur de chargement", "error");
                });
        }

        function debounceFetch() {
            clearTimeout(timer);
            timer = setTimeout(() => fetchRoles(1), 400);
        }

        $searchInput.on('keyup', debounceFetch);

        $(document).on('click', '#datapart-container .pagination a', function (e) {
            e.preventDefault();
            const href = $(this).attr('href');
            if (!href || href === '#') return;
            const url = new URL(href, window.location.origin);
            const page = url.searchParams.get('page');
            if (!page) return;
            fetchRoles(page);
        });
    });
</script>

