<!--begin::Table-->
<div id="kt_table_users_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
    <div class="table-responsive">
        <table class="table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer" id="kt_table_users">
            <thead>
                <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="User: activate to sort column ascending" style="width: 225.008px;">Logo
                    </th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="User: activate to sort column ascending" style="width: 225.008px;">Nom de la structure
                    </th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="Role: activate to sort column ascending" style="width: 125px;">Adresse</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="Last login: activate to sort column ascending" style="width: 125px;">Telephone</th>
                    <th class="text-end min-w-100px sorting_disabled" rowspan="1" colspan="1" aria-label="Actions"
                        style="width: 100px;">Actions</th>
                </tr>
                <!--end::Table row-->
            </thead>
            <tbody id="societesTableBody" class="text-gray-600 fw-bold">
                @forelse ($societes as $societe)
                    <tr class="odd">
                        <td class="d-flex align-items-center">
                            <div class="symbol symbol-circle symbol-50px overflow-hidden">
                                <div class="symbol-label">
                                    @if($societe->logo)
                                        <img src="{{ asset('storage/' . $societe->logo) }}" alt="Logo" width="50">
                                    @else
                                        <span class="text-muted fs-8">Pas de logo</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $societe->nom }}</td>
                        <td>{{ $societe->adresse }}</td>
                        <td>{{ $societe->telephone }}</td>
                        <td class="text-end">
                            <a href="#" class="btn btn-light btn-active-light-primary btn-sm" data-kt-menu-trigger="click"
                                data-kt-menu-placement="bottom-end">Actions
                                <span class="svg-icon svg-icon-5 m-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none">
                                        <path
                                            d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z"
                                            fill="black"></path>
                                    </svg>
                                </span>
                            </a>
                            <!--begin::Menu-->
                            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4"
                                data-kt-menu="true">
                                <div class="menu-item px-3">
                                    <a href="{{ route('admin.societes.show', $societe->id) }}"
                                        class="menu-link px-3 d-flex align-items-center gap-2">
                                        <i class="bi bi-eye text-info"></i>
                                        <span>Détails</span>
                                    </a>
                                </div>
                                {{-- <div class="menu-item px-3">
                                    <a data-bs-toggle="modal" data-bs-target="#kt_modal_new_user"
                                        data-societe-id="{{ $societe->id }}" data-societe-nom="{{ $societe->nom }}"
                                        class="menu-link px-3" data-kt-users-table-filter="delete_row">Ajouter un
                                        utilisateur</a>
                                </div> --}}
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3 open-edit-modal" data-bs-toggle="modal"
                                        data-bs-target="#kt_modal_edit_societe" data-id="{{ $societe->id }}"
                                        data-nom="{{ $societe->nom }}" data-adresse="{{ $societe->adresse }}"
                                        data-telephone="{{ $societe->telephone }}"
                                        data-logo="{{ $societe->logo ? asset('storage/' . $societe->logo) : '' }}"
                                        data-kt-users-table-filter="delete_row">
                                        <i class="bi bi-pencil-square text-warning me-2"></i>
                                        <span>Modifier</span>
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            Aucune structure enregistrée
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div id="paginationContainer" class="mt-5">
            {{ $societes->links('components.pagination') }}
        </div>
    </div>

    @include('pages.admin.societes.modal.edit')
    @include('pages.admin.societes.modal-user')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const societesAdminBase = @json(url('/admin/societes'));
            const modal = document.getElementById('kt_modal_edit_societe');

            modal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;

                const id = button.getAttribute('data-id');
                const nom = button.getAttribute('data-nom');
                const adresse = button.getAttribute('data-adresse');
                const telephone = button.getAttribute('data-telephone');

                document.getElementById('edit_id').value = id;
                document.getElementById('edit_nom').value = nom;
                document.getElementById('edit_adresse').value = adresse;
                document.getElementById('edit_telephone').value = telephone;

                const form = document.getElementById('editSocieteForm');
                form.action = societesAdminBase + '/' + id;
            });

        });
    </script>