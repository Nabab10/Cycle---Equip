<div class="row g-6 g-xl-9 mt-1">
    <div class="col-xl-4">
        <div class="card card-flush h-xl-100">
            <div class="card-header pt-5">
                <div class="card-title flex-column">
                    <span class="fs-2hx fw-bold text-gray-900">{{ $entrepots->count() }}</span>
                    <span class="text-gray-500 pt-1 fw-semibold fs-6">Nombre d'entrepots</span>
                </div>
            </div>
            <div class="card-body d-flex align-items-end pt-0">
                <span class="text-gray-600 fw-semibold">
                    @if ($entrepots->isEmpty())
                        Cette societe ne dispose d'aucun entrepot pour le moment.
                    @elseif ($entrepots->count() > 1)
                        Cette societe dispose de plusieurs entrepots.
                    @else
                        Cette societe dispose d'un seul entrepot.
                    @endif
                </span>
            </div>
        </div>
    </div>
    <div class="col-xl-8">
        <div class="card card-flush h-xl-100">
            <div class="card-header pt-5">
                <div class="card-title flex-column">
                    <h3 class="fw-bold m-0">Appareils par entrepot</h3>
                    <span class="text-gray-500 mt-1 fw-semibold fs-6">Repartition des appareils de {{ $societe->nom }}</span>
                </div>
            </div>
            <div class="card-body pt-4">
                @forelse ($entrepots as $entrepot)
                    <div class="d-flex flex-stack py-4 {{ !$loop->last ? 'border-bottom border-gray-300 border-bottom-dashed' : '' }}">
                        <div class="d-flex flex-column">
                            <span class="fw-bold text-gray-900 fs-6">{{ $entrepot->nom }}</span>
                         
                        </div>
                        <span class="badge badge-light-primary fw-bold px-4 py-3">
                            {{ $entrepot->appareils_count }}
                            {{ $entrepot->appareils_count > 1 ? 'appareils' : 'appareil' }}
                        </span>
                    </div>
                @empty
                    <div class="text-center text-muted py-10">
                        Aucun entrepot disponible pour cette societe.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
<div class="card card-flush mt-6 mt-xl-9">
    <div class="card-header mt-5">
        <div class="card-title flex-column">
            <h3 class="fw-bold m-0">Liste des utilisateurs de {{ $societe->nom }}</h3>
        </div>
        <div class="card-toolbar my-1">
            <div class="me-6 my-1">
                <select id="kt_filter_year" name="year" data-control="select2" data-hide-search="true"
                    class="w-125px form-select form-select-solid form-select-sm select2-hidden-accessible"
                    data-select2-id="select2-data-kt_filter_year" tabindex="-1" aria-hidden="true"
                    data-kt-initialized="1">
                    <option value="All" selected="" data-select2-id="select2-data-34-vmwg">Tous</option>
                    <option value="thisyear">Actif</option>
                    <option value="thismonth">Inactif</option>

                </select>
            </div>
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-outline ki-magnifier fs-3 position-absolute ms-3"></i> <input type="text"
                    id="searchDetails" class="form-control form-control-solid form-select-sm w-150px ps-9"
                    placeholder="Recherche ...">
            </div>
        </div>
    </div>

    <div class="card-body pt-0">
        <div class="table-responsive">
            <div id="kt_profile_overview_table_wrapper" class="dt-container dt-bootstrap5 dt-empty-footer">
                <div id="" class="table-responsive">
                    <table id="societeUsersTable"
                        class="table table-row-bordered table-row-dashed gy-4 align-middle fw-bold dataTable"
                        style="width: 100%;">
                        <colgroup>
                            <col data-dt-column="0" style="width: 468.188px;">
                            <col data-dt-column="1" style="width: 280.917px;">
                            <col data-dt-column="2" style="width: 168.542px;">
                            <col data-dt-column="3" style="width: 168.958px;">
                            <col data-dt-column="4" style="width: 113.562px;">
                        </colgroup>
                        <thead class="fs-7 text-gray-500 text-uppercase">
                            <tr>
                                <th class="min-w-150px">Nom</th>
                                <th class="min-w-150px">Prénom</th>
                                <th class="min-w-90px">Email</th>
                                <th class="min-w-90px">Poste</th>
                                <th class="min-w-90px">Statut</th>
                            </tr>
                        </thead>
                        <tbody id="societeUsersTableBody" class="fs-6">
                            @forelse ($users as $user)
                          
                                <tr>
                                    <td>
                                        {{ $user->nom }}
                                    </td>
                                    <td>
                                        {{ $user->prenom }}
                                    </td>
                                    <td>
                                        <span class="badge badge-light-primary fw-bold px-4 py-3">
                                            {{ $user->email }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $user->poste }}
                                    </td>
                                    <td>
                                        @if($user->status == 1)
                                            <span class="badge badge-light-success fw-bold">
                                                Actif
                                            </span>
                                        @else
                                            <span class="badge badge-light-danger fw-bold">
                                                Inactif
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        Aucun utilisateur disponible
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div id="societePagination" class="mt-5">
                        {{ $users->links('components.pagination') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
