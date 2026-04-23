<?php

namespace Tests\Feature;

use App\Models\Appareil;
use App\Models\Societe;
use App\Models\User;
use App\Services\ActivityLogService;
use Barryvdh\DomPDF\PDF as DomPdfWrapper;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class FicheDownloadTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }

    public function test_fiche_download_returns_a_pdf_with_a_safe_filename(): void
    {
        $societe = Societe::create([
            'nom' => 'Delcom Group',
            'adresse' => 'Cotonou',
            'telephone' => '97000000',
        ]);

        $user = User::create([
            'nom' => 'Test',
            'prenom' => 'User',
            'email' => 'download@example.com',
            'poste' => 'Technicien',
            'societe_id' => $societe->id,
            'status' => 1,
            'password' => bcrypt('password'),
        ]);

        $permission = Permission::create([
            'name' => 'appareils.view_own_societe',
            'guard_name' => 'web',
        ]);
        $user->givePermissionTo($permission);

        $appareil = Appareil::create([
            'nom' => 'Balance / Controle 01',
            'entrepot' => 'Magasin',
            'societe_id' => $societe->id,
            'status' => 1,
        ]);

        $this->app->instance(
            ActivityLogService::class,
            Mockery::mock(ActivityLogService::class, function ($mock): void {
                $mock->shouldReceive('log')->once();
            })
        );

        $pdfMock = Mockery::mock(DomPdfWrapper::class);
        $pdfMock->shouldReceive('output')->andReturn('%PDF-test%');

        Pdf::shouldReceive('loadView')
            ->once()
            ->with('pages.fiches.pdf', Mockery::on(function (array $data) use ($appareil): bool {
                return isset($data['appareil']) && $data['appareil']->is($appareil);
            }))
            ->andReturn($pdfMock);

        $response = $this->actingAs($user)->get(route('fiche.download', ['id' => $appareil->id]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $response->assertHeader('content-disposition', 'attachment; filename=fiche_appareil_balance_controle_01.pdf');
    }
}
