<?php

namespace Database\Seeders;

use App\Models\Societe;
use Illuminate\Database\Seeder;

class SocieteSeeder extends Seeder
{
    public function run(): void
    {
        $societes = [
            ['nom' => 'DELCOM GROUP', 'adresse' => 'Cotonou, Bénin'],
            ['nom' => 'URPHORAN', 'adresse' => 'Cotonou, Bénin'],
        ];

        foreach ($societes as $societe) {
            Societe::firstOrCreate(
                ['nom' => $societe['nom']],
                ['adresse' => $societe['adresse']]
            );
        }
    }
}
