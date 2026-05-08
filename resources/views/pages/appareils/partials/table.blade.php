<!-- TABLE CONTAINER -->
<div id="kt_table_users_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
    <div class="table-responsive custom-table-responsive">
        <div class="scroll-hint" aria-hidden="true">
            <span class="scroll-hint__fade"></span>
            <span class="scroll-hint__badge">
                <i class="bi bi-chevron-double-right me-1"></i>
                Scroll
            </span>
        </div>
        <table class="table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer" id="kt_table_users">
            <thead>
                <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                    <th class="min-w-125px">Image</th>
                    <th class="min-w-125px">Nom</th>
                    <th class="min-w-125px">Entrepot</th>
                    <th class="min-w-125px">Provenance</th>
                    <th class="min-w-125px">Marque</th>
                    <th class="min-w-125px">Type</th>
                    <th class="min-w-125px">Serie</th>
                    <th class="min-w-150px">Domaine de mesure</th>
                    <th class="min-w-125px">Code équipement</th>
                    <th class="min-w-125px">Designation</th>
                    <th class="min-w-125px">Plage de mesure</th>
                    <th class="min-w-125px">Fournisseur</th>
                    <th class="min-w-125px">Bon de commande</th>
                    <th class="min-w-125px">Laboratoire</th>
                    <th class="min-w-150px">Numero de certificat</th>
                    <th class="min-w-150px">Date de certificat</th>
                    <th class="min-w-125px">Périodicité</th>
                    <th class="min-w-125px">Date de reception</th>
                    <th class="min-w-150px">Date de mise en service</th>
                    <th class="min-w-125px">Société</th>
                    <th class="min-w-125px">Statut</th>
                    <th class="min-w-125px">Statut Infos</th>
                    <th class="text-end min-w-100px">Actions</th>
                </tr>
            </thead>
            <tbody id="appareilsTableBody" class="text-gray-600 fw-bold">
                @forelse($appareils as $appareil)
                <tr class="odd {{ (int) $appareil->status !== 1 ? 'appareil-inactif' : '' }}">
                    <td class="d-flex align-items-center">
                        @if(!empty($appareil->photos) && count($appareil->photos) > 0)
                            <img src="{{ asset('storage/' . $appareil->photos[0]) }}" alt="photo"
                                class="rounded-circle me-2" width="40" height="40" style="object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-secondary me-2 d-flex align-items-center justify-content-center"
                                style="width:40px; height:40px; color:white;">
                                {{ strtoupper(substr($appareil->nom, 0, 1)) }}
                            </div>
                        @endif
                    </td>
                    <td>{{ $appareil->nom }}</td>
                    <td>{{ $appareil->entrepot ?? '-' }}</td>
                    <td>{{ $appareil->provenance ?? '-' }}</td>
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
                    <td>
                        @if($appareil->status == 1)
                            <span class="badge badge-light-success">Actif</span>
                        @else
                            <span class="badge badge-light-danger">Inactif</span>
                        @endif
                    </td>
                    <td>
                        @if($appareil->statut_info)
                            <span class="badge badge-light-success">Complet</span>
                        @else
                            <span class="badge badge-light-warning">Incomplet</span>
                        @endif
                    </td>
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

                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-200px py-4" data-kt-menu="true">
                            <div class="menu-item px-3">
                                @can('fiches_techniques.view')
                                    <a href="{{ route('fiche.show', $appareil->id) }}" class="menu-link px-3">
                                        <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                                        Voir la fiche technique
                                    </a>
                                @endcan
                            </div>
                        
                            @if((int) $appareil->status !== 1)
                                @can('can_archive_appareil')
                                    <div class="menu-item px-3">
                                        <button type="button"
                                            class="menu-link px-3 border-0 bg-transparent w-100 text-start btn-restore"
                                            data-bs-toggle="modal"
                                            data-bs-target="#restoreModal"
                                            data-action="{{ route('appareils.restore', $appareil->id) }}">
                                            <i class="bi bi-arrow-counterclockwise me-2 text-success"></i>
                                            Désarchiver
                                        </button>
                                    </div>
                                @endcan
                            @else
                                @can('can_add_action')
                                    <div class="menu-item px-3">
                                        <a data-bs-toggle="modal"
                                           data-bs-target="#action_modal"
                                           data-appareil-id="{{ $appareil->id }}"
                                           class="menu-link px-3">
                                            <i class="bi bi-plus-circle me-2 text-success"></i>
                                            Ajouter une action
                                        </a>
                                    </div>
                                @endcan
                        
                                @can('can_edit_appareil')
                                    <div class="menu-item px-3">
                                        <a href="#"
                                           data-bs-toggle="modal"
                                           data-bs-target="#kt_appareil_edit"
                                           data-id="{{ $appareil->id }}"
                                           data-nom="{{ $appareil->nom }}"
                                           data-marque="{{ $appareil->marque }}"
                                           data-type="{{ $appareil->type }}"
                                           data-provenance="{{ $appareil->provenance }}"
                                           data-fournisseur="{{ $appareil->fournisseur }}"
                                           data-entrepot="{{ $appareil->entrepot }}"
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
                                           data-date_mise_service="{{ $appareil->date_mise_service }}"
                                           data-statut_info="{{ (int) $appareil->statut_info }}"
                                           class="menu-link px-3">
                                            <i class="bi bi-pencil-square me-2 text-warning"></i>
                                            Modifier
                                        </a>
                                    </div>
                                @endcan
                        
                                @can('can_archive_appareil')
                                    <div class="menu-item px-3">
                                        <form action="{{ route('appareils.destroy', $appareil->id) }}"
                                              method="POST"
                                              class="archive-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    class="menu-link px-3 border-0 bg-transparent w-100 text-start btn-archive"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal"
                                                    data-action="{{ route('appareils.destroy', $appareil->id) }}">
                                                <i class="bi bi-archive me-2 text-danger"></i>
                                                Archiver
                                            </button>
                                        </form>
                                    </div>
                                @endcan
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="19" class="text-center">Aucun appareil trouvé</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-5" id="paginationContainer">
            {{ $appareils->links('components.pagination') }}
        </div>
    </div>
</div>


<style>
    .custom-table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        position: relative;
    }

    .table th,
    .table td {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .table tr {
        height: 50px;
    }

    .scroll-hint {
        position: sticky;
        right: 0;
        top: 8px;
        height: 0;
        z-index: 20;
        pointer-events: none;
    }

    .scroll-hint__fade {
        position: absolute;
        right: 0;
        top: 0;
        width: 64px;
        height: 44px;
        background: linear-gradient(90deg, rgba(255, 255, 255, 0), rgba(255, 255, 255, 0.95));
        border-radius: 10px;
    }

    .scroll-hint__badge {
        position: absolute;
        right: 8px;
        top: 8px;
        display: inline-flex;
        align-items: center;
        padding: 4px 8px;
        font-size: 12px;
        font-weight: 600;
        color: #3f4254;
        background: rgba(255, 255, 255, 0.85);
        border: 1px solid rgba(0, 0, 0, 0.08);
        border-radius: 999px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        animation: scrollHintPulse 1.6s ease-in-out infinite;
    }

    @keyframes scrollHintPulse {

        0%,
        100% {
            transform: translateX(0);
            opacity: 0.85;
        }

        50% {
            transform: translateX(-6px);
            opacity: 1;
        }
    }

    .appareil-inactif .scroll-hint__badge {
        opacity: 0.85;
    }

    .appareil-inactif {
        background: #f5f8fa;
        color: #a1a5b7 !important;
    }

    .appareil-inactif td {
        color: #a1a5b7 !important;
    }

    .appareil-inactif img,
    .appareil-inactif .rounded-circle {
        filter: grayscale(100%);
        opacity: 0.75;
    }


    .custom-table-responsive::-webkit-scrollbar {
        height: 6px;
    }

    .custom-table-responsive::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.2);
        border-radius: 3px;
    }

    .table thead th {
        position: sticky;
        top: 0;
        background: #fff;
        z-index: 10;
    }

    .mt-5 {
        display: flex;
        justify-content: center;
    }
</style>