<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mouvements consommable</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background: #f5f5f5; }
    </style>
</head>
<body>
    <h2>Mouvements - {{ $consommable->nom }}</h2>
    <p>Stock actuel: {{ number_format((float) $consommable->stock_actuel, 2, ',', ' ') }} {{ $consommable->unite }}</p>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Quantite</th>
                <th>Motif</th>
                <th>Utilisateur</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mouvements as $m)
                <tr>
                    <td>{{ optional($m->date_mouvement)->format('d/m/Y') }}</td>
                    <td>{{ $m->type }}</td>
                    <td>{{ number_format((float) $m->quantite, 2, ',', ' ') }}</td>
                    <td>{{ $m->motif ?: '-' }}</td>
                    <td>{{ $m->user?->nom }} {{ $m->user?->prenom }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Aucun mouvement.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

