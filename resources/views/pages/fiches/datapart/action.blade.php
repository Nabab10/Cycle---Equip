<div class="card card-flush mt-6 mt-xl-9">
    @php
        $hasActions = ($totalActions ?? 0) > 0;
    @endphp
    <div class="card-header mt-5">
        <div class="card-title flex-column">
            <h3 class="fw-bold mb-1">Listes des actions réalisées sur l'appareil</h3> <br>

            <span class="text-primary">Total des actions ({{ $totalActions }}) </span>
        </div>
        <div class="card-toolbar my-1">
            <div class="me-6 my-1 {{ $hasActions ? '' : 'filters-disabled' }}">
                <select id="kt_filter_year" name="year" data-control="select2" data-hide-search="true"
                    class="w-125px form-select form-select-solid form-select-sm select2-hidden-accessible"
                    data-select2-id="select2-data-kt_filter_year" tabindex="-1" aria-hidden="true"
                    data-kt-initialized="1"
                    @disabled(!$hasActions)>
                    <option value="All" selected="" data-select2-id="select2-data-34-vmwg">Tout le temps</option>
                    <option value="thisyear">Cette année</option>
                    <option value="thismonth">Ce mois-ci</option>
                    <option value="lastmonth">Le mois dernier</option>
                    <option value="last90days">Les 90 derniers jours</option>
                </select>
            </div>
            <div class="d-flex align-items-center position-relative my-1 {{ $hasActions ? '' : 'filters-disabled' }}">
                <i class="ki-outline ki-magnifier fs-3 position-absolute ms-3"></i> <input type="text" id="searchAction"
                    class="form-control form-control-solid form-select-sm w-150px ps-9"
                    placeholder="Recherche ..."
                    @disabled(!$hasActions)>
            </div>
        </div>
    </div>

    <div class="card-body pt-0">
        <div class="table-responsive">
            <div id="kt_profile_overview_table_wrapper" class="dt-container dt-bootstrap5 dt-empty-footer">
                <div id="" class="table-responsive">
                    <table id="kt_profile_overview_table"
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
                                <th class="min-w-150px">Date de d'enregistement</th>
                                <th class="min-w-150px">Date de l'action</th>
                                <th class="min-w-150px">Intervenant</th>
                                <th class="min-w-90px">Action</th>
                                <th class="min-w-90px">Description</th>
                            </tr>
                        </thead>
                        <tbody class="fs-6">
                            @forelse($actions as $action)
                                <tr>
                                    <td style="width: 15%;">
                                        {{ $action->date_action 
                                            ? \Carbon\Carbon::parse($action->date_action)->translatedFormat('d M Y') 
                                            : '-' }}
                                    </td>
                        
                                    <td style="width: 20%;">
                                        {{ $action->created_at 
                                            ? \Carbon\Carbon::parse($action->created_at)->translatedFormat('d M Y H:i') 
                                            : '-' }}
                                    </td>
                        
                                    <td style="width: 15%;">
                                        <span class="fw-bold px-4 py-3">
                                            {{ $action->intervenant ?? '-' }}
                                        </span>
                                    </td>
                        
                                    <td style="width: 15%;">
                                        <span class="badge badge-light-primary fw-bold px-4 py-3">
                                            {{ $action->categorie ?? '-' }}
                                        </span>
                                    </td>
                        
                                    <td style="width: 50%;">
                                        {{ $action->description ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        Aucune action enregistrée
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div id="actionsPagination" class="mt-5">
                        {{ $actions->links('components.pagination') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .filters-disabled {
        opacity: 0.5;
        pointer-events: none;
        user-select: none;
    }
</style>
@include('pages.fiches.datapart.scripts')