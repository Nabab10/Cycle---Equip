<?php

namespace Tests\Feature;

use App\Models\Appareil;
use App\Models\Societe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class AppareilVisibilityByRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_user_loses_old_societe_visibility_when_a_role_is_removed(): void
    {
        $delcom = Societe::create([
            'nom' => 'Delcom Group',
            'adresse' => 'Cotonou',
            'telephone' => '97000000',
        ]);

        $phoran = Societe::create([
            'nom' => 'URPHORAN',
            'adresse' => 'Porto-Novo',
            'telephone' => '98000000',
        ]);

        $permission = Permission::create([
            'name' => 'appareils.view_own_societe',
            'guard_name' => 'web',
        ]);

        $delcomRole = Role::create([
            'name' => 'delcom',
            'guard_name' => 'web',
        ]);
        $delcomRole->givePermissionTo($permission);

        $phoranRole = Role::create([
            'name' => 'phoran',
            'guard_name' => 'web',
        ]);
        $phoranRole->givePermissionTo($permission);

        $user = User::create([
            'nom' => 'Test',
            'prenom' => 'User',
            'email' => 'test@example.com',
            'poste' => 'Technicien',
            'societe_id' => $phoran->id,
            'status' => 1,
            'password' => bcrypt('password'),
        ]);

        Appareil::create([
            'nom' => 'Balance Delcom',
            'entrepot' => 'Magasin A',
            'societe_id' => $delcom->id,
            'status' => 1,
        ]);

        Appareil::create([
            'nom' => 'Balance Phoran',
            'entrepot' => 'Magasin B',
            'societe_id' => $phoran->id,
            'status' => 1,
        ]);

        $user->syncRoles(['delcom', 'phoran']);

        $visibleWithTwoRoles = Appareil::query()
            ->visibleByUser($user->fresh())
            ->pluck('nom')
            ->all();

        $this->assertEqualsCanonicalizing(
            ['Balance Delcom', 'Balance Phoran'],
            $visibleWithTwoRoles
        );

        $user->syncRoles(['delcom']);

        $visibleWithOneRole = Appareil::query()
            ->visibleByUser($user->fresh())
            ->pluck('nom')
            ->all();

        $this->assertSame(['Balance Delcom'], $visibleWithOneRole);
    }
}
