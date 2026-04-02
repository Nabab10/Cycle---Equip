<?php

namespace Database\Seeders;

use App\Models\Societe;
use Illuminate\Database\Seeder;

class SocieteSeeder extends Seeder
{
    public function run(): void
    {
        $societes = [
            ['nom' => 'DELCOM GROUP', 'adresse' => 'Cotonou, Bénin', 'telephone' => '01 91 13 48 80 / 01 94 69 45 55 '],
            ['nom' => 'URPHORAN', 'adresse' => 'Cotonou, Bénin' , 'telephone' => '01 91 13 48 80'],
        ];

        foreach ($societes as $societe) {
    Societe::firstOrCreate(
        ['nom' => $societe['nom']],
        [
            'adresse' => $societe['adresse'],
            'telephone' => $societe['telephone'], // ✅ ici
        ]
    );
}
    }
}
