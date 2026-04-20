<div class="table-responsive">
    <table class="table align-middle table-row-dashed fs-6 gy-5">
        <thead>
            <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                <th>Nom</th>
                <th>Unite</th>
                <th>Stock actuel</th>
                <th>Seuil alerte</th>
                <th>Date d'enregistrement</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody class="fw-semibold text-gray-600">
            @forelse($consommables as $consommable)
                <tr>
                    <td>{{ $consommable->nom }}</td>
                    <td>{{ $consommable->unite ?: '-' }}</td>
                    <td>
                        {{ number_format((float) $consommable->stock_actuel, 2, ',', ' ') }}
                        @if((float) $consommable->stock_actuel <= (float) $consommable->seuil_alerte)
                            <span class="badge badge-light-danger ms-2">Critique</span>
                        @endif
                    </td>
                    <td>{{ number_format((float) $consommable->seuil_alerte, 2, ',', ' ') }}</td>
                    <td>{{ optional($consommable->date_enregistrement)->format('d/m/Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route('consommables.show', $consommable) }}" class="btn btn-light-info btn-sm">Details</a>
                        <button class="btn btn-light-primary btn-sm open-edit-consommable"
                            data-id="{{ $consommable->id }}"
                            data-nom="{{ $consommable->nom }}"
                            data-unite="{{ $consommable->unite }}"
                            data-seuil_alerte="{{ $consommable->seuil_alerte }}"
                            data-date_enregistrement="{{ optional($consommable->date_enregistrement)->format('Y-m-d') }}"
                            data-bs-toggle="modal" data-bs-target="#modalEditConsommable">
                            Modifier
                        </button>
                        <button class="btn btn-light-danger btn-sm delete-consommable"
                            data-id="{{ $consommable->id }}">Supprimer</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Aucun consommable trouve.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div id="paginationContainer" class="mt-5">
    {{ $consommables->links('components.pagination') }}
</div>

