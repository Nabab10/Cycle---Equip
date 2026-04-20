<?php

namespace Database\Seeders;

use App\Models\Societe;
use Illuminate\Database\Seeder;

class SocieteSeeder extends Seeder
{
    public function run(): void
    {
        $societes = [
            [
                'nom' => 'Delcom Group',
                'adresse' => 'Cotonou, Bénin',
                'telephone' => '97000000',
            ],
        ];
        foreach ($societes as $societe) {
            Societe::firstOrCreate(
                ['nom' => $societe['nom']],
                [
                    'adresse' => $societe['adresse'],
                    'telephone' => $societe['telephone'],
                ]
            );
        }
    }
}
