<!--begin::Table-->
<div id="kt_table_users_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
    <div class="table-responsive">
        <table class="table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer" id="kt_table_users">
            <thead>
                <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="User: activate to sort column ascending" style="width: 225.008px;">Nom</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="Role: activate to sort column ascending" style="width: 125px;">Prenoms</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="Last login: activate to sort column ascending" style="width: 125px;">Action</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="Last login: activate to sort column ascending" style="width: 125px;">Structure</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="Last login: activate to sort column ascending" style="width: 125px;">Date</th>
            </thead>

            <tbody id="logsTableBody" class="text-gray-600 fw-bold">
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->nom }}</td>
                        <td>{{ $log->prenom }}</td>
                        <td>
                            @php
                                $action = strtolower($log->action ?? '');
                                $badgeClass = match (true) {
                                    str_contains($action, 'connexion') => 'badge badge-light-success',
                                    str_contains($action, 'deconnexion') => 'badge badge-light-dark',
                                    str_contains($action, 'ajoute') => 'badge badge-light-primary',
                                    str_contains($action, 'modifie') => 'badge badge-light-warning',
                                    str_contains($action, 'active') => 'badge badge-light-info',
                                    str_contains($action, 'desactive') => 'badge badge-light-danger',
                                    str_contains($action, 'archive') => 'badge badge-light-danger',
                                    str_contains($action, 'reinitialise') => 'badge badge-light-info',
                                    str_contains($action, 'telecharge') => 'badge badge-light-secondary',
                                    default => 'badge badge-light',
                                };
                            @endphp
                            <div class="{{ $badgeClass }}">
                                {{ $log->action }}
                            </div>
                        </td>
                        <td>{{ $log->societe }}</td>
                        <td>{{ $log->created_at ? $log->created_at->format('d/m/Y à H:i:s') : '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">Aucun log disponible.</td>
                    </tr>
                @endforelse

            </tbody>
          
        </table>
        <div id="paginationContainer" class="mt-5">
            {{ $logs->links('components.pagination') }}
        </div>
    </div>
