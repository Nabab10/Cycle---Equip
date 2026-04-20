<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Societe;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $defaultSociete = Societe::firstOrCreate(
            ['nom' => 'Delcom Group'],
            [
                'adresse' => 'Cotonou, Bénin',
                'telephone' => '97000000',
                'logo' => 'assets/medias/delcom.png',
            ]
        );

        $users = [
            [
                'nom' => 'AGUESSY',
                'prenom' => 'Frejus',
                'email' => 'supportit@delcomgroup-tech.com',
                'poste' => 'Informaticien',
                'role' => 'admin',
                'societe_id' => $defaultSociete->id,
                'password' => 'Frejus@2026',
            ],
            [
                'nom' => 'DOSSOU',
                'prenom' => 'Michel',
                'email' => 'michel.dossou@delcomgroup-tech.com',
                'poste' => 'Directeur Général',
                'role' => 'admin',
                'societe_id' => $defaultSociete->id,
                'password' => 'edOJ78W|MiZ->4g)ic+p4tW',
            ],
        ];

        foreach ($users as $u) {
            Role::firstOrCreate(['name' => $u['role'], 'guard_name' => 'web']);
            $user = User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'nom' => $u['nom'],
                    'prenom' => $u['prenom'],
                    'poste' => $u['poste'],
                    'societe_id' => $u['societe_id'],
                    'password' => Hash::make($u['password']),
                ]
            );
            $user->syncRoles([$u['role']]);
        }
    }
}
