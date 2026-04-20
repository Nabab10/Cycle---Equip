<?php

namespace App\Exports;

use App\Models\Consommable;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ConsommableMouvementsExport implements FromCollection, WithHeadings
{
    public function __construct(private Consommable $consommable, private array $filters = [])
    {
    }

    public function collection()
    {
        $query = $this->consommable->mouvements()->with('user');

        if (!empty($this->filters['type'])) {
            $query->where('type', $this->filters['type']);
        }
        if (!empty($this->filters['date_from'])) {
            $query->whereDate('date_mouvement', '>=', $this->filters['date_from']);
        }
        if (!empty($this->filters['date_to'])) {
            $query->whereDate('date_mouvement', '<=', $this->filters['date_to']);
        }

        return new Collection(
            $query->get()->map(function ($m) {
                return [
                    'Date' => optional($m->date_mouvement)->format('d/m/Y'),
                    'Type' => $m->type,
                    'Quantite' => (float) $m->quantite,
                    'Motif' => $m->motif ?? '-',
                    'Utilisateur' => trim(($m->user?->nom ?? '') . ' ' . ($m->user?->prenom ?? '')),
                ];
            })
        );
    }

    public function headings(): array
    {
        return ['Date', 'Type', 'Quantite', 'Motif', 'Utilisateur'];
    }
}

