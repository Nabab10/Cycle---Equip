<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Création des rôles (guard_name requis par Spatie)
        $roles = ['delcom', 'phoran', 'autres', 'tout'];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(
                ['name' => $roleName, 'guard_name' => 'web']
            );
        }

        // Création des utilisateurs
        $users = [
            [
                'nom' => 'ZINSOU',
                'prenom' => 'Gilles',
                'email' => 'gilleszinsou529@gmail.com',
                'Poste' => 'Admin',
                'role' => 'tout',
            ],
            [
                'nom' => 'AGUESSY',
                'prenom' => 'Frejus',
                'email' => 'supportit@delcomgroup-tech.com',
                'Poste' => 'Admin',
                'role' => 'tout',
            ],
            [
                'nom' => 'DOSSOU',
                'prenom' => 'Michel',
                'email' => 'dossoumichel@gmail.com',
                'Poste' => 'Admin',
                'role' => 'tout',
            ],
        ];

        foreach ($users as $u) {
            $user = User::firstOrCreate(
                ['email' => $u['email']],
                [
                    'nom' => $u['nom'],
                    'prenom' => $u['prenom'],
                    'password' => Hash::make('password'),
                ]
            );
            $user->assignRole($u['role']);
        }
    }
}