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
        // Création des rôles
        $roles = ['Delcom', 'Phoran', 'Autres', 'Tout'];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // Création des utilisateurs
        $users = [
            [
                'nom' => 'ZINSOU',
                'prenom' => 'Gilles',
                'email' => 'gilleszinsou529@gmail.com',
                'role' => 'Tout'
            ],
            [
                'nom' => 'AGUESSY',
                'prenom' => 'Frejus',
                'email' => 'supportit@delcomgroup-tech.com',
                'role' => 'Delcom'
            ],
            [
                'nom' => 'ZINSOU',
                'prenom' => 'Gilson',
                'email' => 'stagiaires@delcomgroup-tech.com',
                'role' => 'Phoran'
            ],
            [
                'nom' => 'ZINSOU',
                'prenom' => 'Nabab',
                'email' => 'tout@test.com',
                'role' => 'Tout'
            ],
        ];

        foreach ($users as $u) {
    $user = User::firstOrCreate(
        ['email' => $u['email']],
        [
            'nom' => $u['nom'],
            'prenom' => $u['prenom'],
            'password' => Hash::make('password')
        ]
    );

    $user->assignRole($u['role']);
}
    }
}