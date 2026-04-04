<!--begin::Table-->
										<div id="kt_table_users_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer"><div class="table-responsive"><table class="table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer" id="kt_table_users">
											<!--begin::Table head-->
											<thead>
												<!--begin::Table row-->
												<tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="User: activate to sort column ascending" style="width: 225.008px;">Nom</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="Role: activate to sort column ascending" style="width: 125px;">Prenoms</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="Last login: activate to sort column ascending" style="width: 125px;">Action</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="Last login: activate to sort column ascending" style="width: 125px;">Société</th>
                                                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1" aria-label="Last login: activate to sort column ascending" style="width: 125px;">Date</th>

												<!--end::Table row-->
											</thead>
											<!--end::Table head-->
											<!--begin::Table body-->
											<tbody id="logsTableBody" class="text-gray-600 fw-bold">
    
    @foreach($logs as $log)
<tr>
    <td>{{ $log->nom }}</td>
    <td>{{ $log->prenom }}</td>
    
    <td>
    @php
        // Définir la classe CSS et le texte selon l'action
        switch($log->action) {
            case str_starts_with($log->action, 'Ajouté appareil'):
                $badgeClass = 'badge-light-primary';
                break;
            case str_starts_with($log->action, 'Modifié appareil'):
                $badgeClass = 'badge-light-warning';
                break;
            case str_starts_with($log->action, 'Supprimé appareil'):
                $badgeClass = 'badge-light-danger';
                break;
            case $log->action === 'Connecté':
                $badgeClass = 'badge-light-success';
                break;
            case $log->action === 'Déconnecté':
                $badgeClass = 'badge-light-danger';
                break;
            default:
                $badgeClass = 'badge-light-secondary';
        }
    @endphp

    <div class="badge {{ $badgeClass }} fw-bolder">
        {{ $log->action }}
    </div>
</td>
    <td>{{ $log->societe }}</td>
    <td>{{ $log->created_at ? $log->created_at->format('d/m/Y à H:i:s') : '-' }}</td>
</tr>
@endforeach
   
</tbody>
											<!--end::Table body-->
										</table></div>


                    
                                <!--end::Table-->


