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
        $roles = ['delcom', 'phoran', 'autres', 'tout'];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(
                ['name' => $roleName, 'guard_name' => 'web']
            );
        }
        $users = [
            [
                'nom' => 'ZINSOU',
                'prenom' => 'Gilles',
                'email' => 'gilleszinsou529@gmail.com',
                'poste' => 'Admin',
                'role' => 'tout',
                'password' => 'Gilles@2026',
            ],
            [
                'nom' => 'AGUESSY',
                'prenom' => 'Frejus',
                'email' => 'supportit@delcomgroup-tech.com',
                'poste' => 'Admin',
                'role' => 'tout',
                'password' => 'Frejus@2026',
            ],
            [
                'nom' => 'DOSSOU',
                'prenom' => 'Michel',
                'email' => 'michel.dossou@delcomgroup-tech.com',
                'poste' => 'Admin',
                'role' => 'tout',
                'password' => 'edOJ78W|MiZ->4g)ic+p4tW',
            ],
        ];

        foreach ($users as $u) {
            $user = User::firstOrCreate(
                ['email' => $u['email']],
                [
                    'nom' => $u['nom'],
                    'prenom' => $u['prenom'],
                    'poste' => $u['poste'],
                    'password' => Hash::make($u['password']),
                ]
            );
            $user->assignRole($u['role']);
        }
    }
}