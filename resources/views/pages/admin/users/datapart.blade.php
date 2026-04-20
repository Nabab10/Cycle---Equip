<!--begin::Table-->
<div id="kt_table_users_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
    <div class="table-responsive">
        <table class="table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer" id="kt_table_users">
            <!--begin::Table head-->
            <thead>
                <!--begin::Table row-->
                <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1"
                        colspan="1" aria-label="User: activate to sort column ascending" style="width: 225.008px;">
                        Nom</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1"
                        colspan="1" aria-label="Role: activate to sort column ascending" style="width: 125px;">
                        Prenoms</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1"
                        colspan="1" aria-label="Last login: activate to sort column ascending" style="width: 125px;">
                        Email</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1"
                        colspan="1" aria-label="Last login: activate to sort column ascending" style="width: 125px;">
                        Poste</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1"
                        colspan="1" aria-label="Last login: activate to sort column ascending" style="width: 125px;">
                        Structure</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1"
                        colspan="1" aria-label="Role: activate to sort column ascending" style="width: 125px;">
                        Role</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1"
                        colspan="1" aria-label="Status: activate to sort column ascending" style="width: 125px;">
                        Status</th>
                    <th class="text-end min-w-100px sorting_disabled" rowspan="1" colspan="1" aria-label="Actions"
                        style="width: 100px;">Actions</th>
                </tr>
            </thead>
            <tbody id="appareilsTableBody" class="text-gray-600 fw-bold">
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->nom }}</td>
                        <td>{{ $user->prenom }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->poste ?? '-' }}</td>
                        <td>{{ $user->societe->nom ?? '-'}}</td>
                        <td>{{ ucfirst($user->roles->first()->name ?? '-') }}</td>
                        <td>
                            @if ((int) $user->status === 1)
                                <span class="badge badge-light-success">Actif</span>
                            @else
                                <span class="badge badge-light-danger">Inactif</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="#" class="btn btn-light btn-active-light-primary btn-sm"
                                data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                Actions
                                <span class="svg-icon svg-icon-5 m-0">
                                </span>
                            </a>
                            <!-- Menu déroulant -->
                            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-200px py-4"
                                data-kt-menu="true">
                                @if ((int) $user->status === 1)
                                    <!-- Réinitialiser mot de passe -->
                                    <div class="menu-item px-3">
                                        <a class="menu-link px-3" data-bs-toggle="modal"
                                            data-bs-target="#modalResetPassword" data-id="{{ $user->id }}"
                                            data-nom="{{ $user->nom }}">
                                            <i class="bi bi-key text-info me-2"></i>
                                            Réinitialiser mdp
                                        </a>
                                    </div>

                                    <!-- Modifier -->
                                    <div class="menu-item px-3">
                                        <a class="menu-link px-3" data-bs-toggle="modal" data-bs-target="#modalEditUser"
                                            data-id="{{ $user->id }}" data-nom="{{ $user->nom }}"
                                            data-prenom="{{ $user->prenom }}" data-email="{{ $user->email }}"
                                            data-poste="{{ $user->poste }}" data-societe-id="{{ $user->societe_id }}"
                                            data-role="{{ $user->roles->first()->name }}">
                                            <i class="bi bi-pencil-square text-warning me-2"></i>
                                            Modifier
                                        </a>
                                    </div>
                                @endif

                                <!-- Activer / Désactiver -->
                                <div class="menu-item px-3">
                                    <a class="menu-link px-3" data-bs-toggle="modal" data-bs-target="#modalDeleteUser"
                                        data-id="{{ $user->id }}" data-nom="{{ $user->nom }}"
                                        data-status="{{ (int) $user->status }}">
                                        @if ((int) $user->status === 1)
                                            <i class="bi bi-person-x text-danger me-2"></i>
                                            Désactiver
                                        @else
                                            <i class="bi bi-person-check text-success me-2"></i>
                                            Activer
                                        @endif
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Aucun utilisateur</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div id="paginationContainer" class="mt-5">
                {{ $users->links('components.pagination') }}
        </div>
    </div>
