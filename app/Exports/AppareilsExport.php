<?php

namespace App\Exports;

use App\Models\Appareil;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Collection;

class AppareilsExport implements FromCollection
{
    protected $appareils;

    public function __construct(Collection $appareils)
    {
        $this->appareils = $appareils;
    }

    public function collection()
    {
        return $this->appareils->map(function ($a) {
            return [
                'Nom' => $a->nom,
                'Marque' => $a->marque,
                'Type' => $a->type,
                'Série' => $a->numero_serie,
                'Société' => $a->societe->nom ?? '-',
                'Date' => $a->date,
            ];
        });
    }
}


