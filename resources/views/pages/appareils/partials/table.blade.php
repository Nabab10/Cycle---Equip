<div id="kt_table_users_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
    <div class="table-responsive">
        <table class="table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer" id="kt_table_users">
            <thead>
                <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="User: activate to sort column ascending" style="width: 225.008px;">Image</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="User: activate to sort column ascending" style="width: 225.008px;">Nom</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="Role: activate to sort column ascending" style="width: 125px;">Marque</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="Last login: activate to sort column ascending" style="width: 125px;">Type</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="Two-step: activate to sort column ascending" style="width: 125px;">Serie</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="Joined Date: activate to sort column ascending" style="width: 125px;">Domaine de
                        mesure</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="User: activate to sort column ascending" style="width: 225.008px;">Code de
                        l'équipement</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="User: activate to sort column ascending" style="width: 225.008px;">Designation</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="User: activate to sort column ascending" style="width: 225.008px;">Plage de mesure
                    </th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="User: activate to sort column ascending" style="width: 225.008px;">Fournisseur</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="User: activate to sort column ascending" style="width: 225.008px;">Bon de commande
                    </th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="User: activate to sort column ascending" style="width: 225.008px;">Laboratoire</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="User: activate to sort column ascending" style="width: 225.008px;">Numero de
                        certificat</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="User: activate to sort column ascending" style="width: 225.008px;">Date de
                        certificat</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="User: activate to sort column ascending" style="width: 225.008px;">Perodicité</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="User: activate to sort column ascending" style="width: 225.008px;">Date de reception
                    </th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="User: activate to sort column ascending" style="width: 225.008px;">Date de mise en
                        service</th>
                    <th class="min-w-125px sorting" tabindex="0" aria-controls="kt_table_users" rowspan="1" colspan="1"
                        aria-label="User: activate to sort column ascending" style="width: 225.008px;">Société</th>
                    <th class="text-end min-w-100px sorting_disabled" rowspan="1" colspan="1" aria-label="Actions"
                        style="width: 100px;">Actions</th>
                </tr>
            </thead>
            <tbody id="appareilsTableBody" class="text-gray-600 fw-bold">
                @forelse($appareils->where('statut', 1) as $appareil)
                    <tr class="odd">
                        <td>{{ $appareil->nom }}</td>
                        <td>{{ $appareil->nom }}</td>
                        <td>{{ $appareil->marque ?? '-' }}</td>
                        <td>{{ $appareil->type ?? '-' }}</td>
                        <td>{{ $appareil->numero_serie ?? '-' }}</td>
                        <td>{{ $appareil->domaine_mesure ?? '-' }}</td>
                        <td>{{ $appareil->code_equipement ?? '-' }}</td>
                        <td>{{ $appareil->designation ?? '-' }}</td>
                        <td>{{ $appareil->plage_mesure ?? '-' }}</td>
                        <td>{{ $appareil->fournisseur ?? '-' }}</td>
                        <td>{{ $appareil->bon_commande ?? '-' }}</td>
                        <td>{{ $appareil->laboratoire ?? '-' }}</td>
                        <td>{{ $appareil->certificat_numero ?? '-' }}</td>
                        <td>{{ $appareil->date_certificat ?? '-' }}</td>
                        <td>{{ $appareil->periodicite ?? '-' }}</td>
                        <td>{{ $appareil->date_reception ?? '-' }}</td>
                        <td>{{ $appareil->date_mise_service ?? '-' }}</td>
                        <td>{{ $appareil->societe->nom ?? '-' }}</td>

                        <td class="text-end">
                            <a href="#" class="btn btn-light btn-active-light-primary btn-sm" data-kt-menu-trigger="click"
                                data-kt-menu-placement="bottom-end">
                                Actions

                                <span class="svg-icon svg-icon-5 m-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none">
                                        <path
                                            d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z"
                                            fill="black" />
                                    </svg>
                                </span>
                            </a>

                            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-200px py-4{{ $appareil->id }}"
                                data-kt-menu="true">

                                <!-- Voir fiche -->
                                <div class="menu-item px-3">
                                    <a href="{{ route('fiche.show', $appareil->id) }}" class="menu-link px-3">
                                        <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                                        Voir la fiche technique
                                    </a>
                                </div>

                                @if(!auth()->user()->hasRole('tout'))

                                    <!-- Ajouter action -->
                                    <div class="menu-item px-3">
                                        <a data-bs-toggle="modal" data-bs-target="#action_modal"
                                            data-appareil-id="{{ $appareil->id }}" class="menu-link px-3">
                                            <i class="bi bi-plus-circle me-2 text-success"></i>
                                            Ajouter une action
                                        </a>
                                    </div>

                                    <!-- Modifier -->
                                    <div class="menu-item px-3">
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#kt_modal_edit_address"
                                            data-id="{{ $appareil->id }}" data-nom="{{ $appareil->nom }}"
                                            data-marque="{{ $appareil->marque }}" data-type="{{ $appareil->type }}"
                                            data-fournisseur="{{ $appareil->fournisseur }}"
                                            data-numero_serie="{{ $appareil->numero_serie }}"
                                            data-code_equipement="{{ $appareil->code_equipement }}"
                                            data-designation="{{ $appareil->designation }}"
                                            data-domaine_mesure="{{ $appareil->domaine_mesure }}"
                                            data-plage_mesure="{{ $appareil->plage_mesure }}"
                                            data-bon_commande="{{ $appareil->bon_commande }}"
                                            data-laboratoire="{{ $appareil->laboratoire }}"
                                            data-certificat_numero="{{ $appareil->certificat_numero }}"
                                            data-date_certificat="{{ $appareil->date_certificat }}"
                                            data-periodicite="{{ $appareil->periodicite }}"
                                            data-date_reception="{{ $appareil->date_reception }}"
                                            data-date_mise_service="{{ $appareil->date_mise_service }}" class="menu-link px-3">
                                            <i class="bi bi-pencil-square me-2 text-warning"></i>
                                            Modifier
                                        </a>
                                    </div>

                                    <!-- Supprimer -->
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3 open-delete-modal" data-id="{{ $appareil->id }}">
                                            <i class="bi bi-trash me-2 text-danger"></i>
                                            Supprimer
                                        </a>
                                    </div>

                                @endif

                            </div>

                        </td>
                        <!--end::Action=-->
                    </tr>
                    <tr class="even">
                @empty
                        <tr>
                            <td colspan="16" class="text-center">Aucun appareil trouvé</td>
                        </tr>
                    @endforelse
            </tbody>
            <!--end::Table body-->
        </table>
    </div>