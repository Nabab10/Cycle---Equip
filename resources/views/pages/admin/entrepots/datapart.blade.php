<div class="table-responsive">
    <table class="table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer">
        <thead>
            <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                <th>Nom</th>
                <th>Structure</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody class="text-gray-600 fw-bold">
            @forelse($entrepots as $entrepot)
                <tr class="{{ (int) $entrepot->status !== 1 ? 'entrepot-inactif' : '' }}">
                    <td>{{ $entrepot->nom }}</td>
                    <td>{{ $entrepot->societe?->nom ?: '-' }}</td>
                    <td>
                        @if((int) $entrepot->status === 1)
                            <span class="badge badge-light-success">Actif</span>
                        @else
                            <span class="badge badge-light-danger">Archive</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="#" class="btn btn-light btn-active-light-primary btn-sm"
                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                            Actions
                            <span class="svg-icon svg-icon-5 m-0"></span>
                        </a>
                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-200px py-4"
                            data-kt-menu="true">
                            @if((int) $entrepot->status === 1)
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 border-0 bg-transparent w-100 text-start open-edit-entrepot"
                                        data-id="{{ $entrepot->id }}" data-nom="{{ $entrepot->nom }}"
                                        data-societe-id="{{ $entrepot->societe_id }}"
                                        data-bs-toggle="modal" data-bs-target="#entrepotEditModal">
                                        <i class="bi bi-pencil-square text-warning me-2"></i>
                                        Modifier
                                    </button>
                                </div>
                                    <div class="menu-item px-3">
                                        <button class="menu-link px-3 border-0 bg-transparent w-100 text-start btn-archive-entrepot"
                                            data-bs-toggle="modal" data-bs-target="#archiveEntrepotModal"
                                            data-action="{{ route('admin.entrepots.destroy', $entrepot) }}"
                                            data-entrepot-nom="{{ $entrepot->nom }}">
                                            <i class="bi bi-archive text-danger me-2"></i>
                                            Archiver
                                        </button>
                                    </div>
                                @else
                                    <div class="menu-item px-3">
                                        <button class="menu-link px-3 border-0 bg-transparent w-100 text-start btn-restore-entrepot"
                                            data-bs-toggle="modal" data-bs-target="#restoreEntrepotModal"
                                            data-action="{{ route('admin.entrepots.restore', $entrepot) }}"
                                            data-entrepot-nom="{{ $entrepot->nom }}">
                                            <i class="bi bi-arrow-counterclockwise text-success me-2"></i>
                                            Desarchiver
                                        </button>
                                </div>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Aucun entrepot trouve.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div id="paginationContainer" class="mt-5">
    {{ $entrepots->links('components.pagination') }}
</div>

<style>
    .entrepot-inactif {
        background: #f5f8fa;
    }

    .entrepot-inactif td {
        color: #a1a5b7 !important;
    }
</style>
