<?php

namespace App\Exports;

use App\Models\Appareil;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class AppareilsExport implements FromCollection, WithHeadings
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
            'Marque' => $a->marque ?? '-',
            'Type' => $a->type ?? '-',
            'Série' => $a->numero_serie ?? '-',
            'Code équipement' => $a->code_equipement ?? '-',
            'Désignation' => $a->designation ?? '-',
            'Domaine de mesure' => $a->domaine_mesure ?? '-',
            'Plage de mesure' => $a->plage_mesure ?? '-',
            'Fournisseur' => $a->fournisseur ?? '-',
            'Bon de commande' => $a->bon_commande ?? '-',
            'Laboratoire' => $a->laboratoire ?? '-',
            'N° certificat' => $a->certificat_numero ?? '-',
            'Date certificat' => $a->date_certificat ?? '-',
            'Périodicité' => $a->periodicite ?? '-',
            'Date réception' => $a->date_reception ?? '-',
            'Date mise en service' => $a->date_mise_service ?? '-',
            'Société' => $a->societe->nom ?? '-',
        ];
    });
}

public function headings(): array
{
    return [
        'Nom', 'Marque', 'Type', 'Série', 'Code équipement', 'Désignation', 
        'Domaine de mesure', 'Plage de mesure', 'Fournisseur', 'Bon de commande', 
        'Laboratoire', 'N° certificat', 'Date certificat', 'Périodicité', 
        'Date réception', 'Date mise en service', 'Société'
    ];
}
}