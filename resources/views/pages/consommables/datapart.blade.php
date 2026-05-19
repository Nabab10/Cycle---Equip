<div class="table-responsive">
    <table class="table align-middle table-row-dashed fs-6 gy-5">
        <thead>
            <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                <th>Nom</th>
                <th>Unite</th>
                <th>Entrepôt</th>
                <th>Stock actuel</th>
                <th>Date d'enregistrement</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody class="fw-semibold text-gray-600">
            @forelse($consommables as $consommable)
                <tr>
                    <td>{{ $consommable->nom }}</td>
                    <td>{{ $consommable->unite ?: '-' }}</td>
                    <td>{{ $consommable->entrepot }}</td>
                    <td>
                        {{ number_format((float) $consommable->stock_actuel, 2, ',', ' ') }}
                    </td>
                    <td>{{ optional($consommable->date_enregistrement)->format('d/m/Y') }}</td>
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
                                <a href="{{ route('consommables.show', $consommable) }}" class="menu-link px-3">
                                    <i class="bi bi-eye me-2 text-info"></i>
                                    Détails
                                </a>
                            </div>
                        
                            @can('consommables.update')
                                <div class="menu-item px-3">
                                    <button type="button"
                                        class="menu-link px-3 border-0 bg-transparent w-100 text-start open-edit-consommable"
                                        data-id="{{ $consommable->id }}"
                                        data-nom="{{ $consommable->nom }}"
                                        data-unite="{{ $consommable->unite }}"
                                        data-entrepot="{{ $consommable->entrepot }}"
                                        data-seuil_alerte="{{ $consommable->seuil_alerte }}"
                                        data-date_enregistrement="{{ optional($consommable->date_enregistrement)->format('Y-m-d') }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditConsommable">
                                        <i class="bi bi-pencil-square me-2 text-warning"></i>
                                        Modifier
                                    </button>
                                </div>
                                {{-- <div class="menu-item px-3">
                                    <button type="button"
                                        class="menu-link px-3 border-0 bg-transparent w-100 text-start delete-consommable"
                                        data-id="{{ $consommable->id }}">
                                        <i class="bi bi-trash me-2 text-danger"></i>
                                        Supprimer
                                    </button>
                                </div> --}}
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Aucun consommable trouve.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div id="paginationContainer" class="mt-5">
    {{ $consommables->links('components.pagination') }}
</div>
