<?php

namespace Tests\Feature;

use App\Http\Controllers\PsychologicalFollowupController;
use App\Http\Controllers\PaymentController;
use App\Models\PsychologicalEvaluation;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ViewErrorBag;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PsychologicalConclusionSharingTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_timeline_only_receives_the_general_conclusion_selected_for_family(): void
    {
        $clubId = DB::table('clubs')->insertGetId([
            'name' => 'Club de prueba',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $student = $this->makeStudent($clubId);
        $evaluation = PsychologicalEvaluation::create([
            'club_id' => $clubId,
            'student_id' => $student->id,
            'evaluator_name' => 'Psicólogo de prueba',
            'evaluated_on' => '2026-11-17',
            'conclusions' => 'Conclusión general aprobada para compartir.',
            'share_conclusion_with_parent' => false,
            'proposal' => 'Propuesta interna no compartida.',
        ]);

        $parent = User::factory()->create([
            'club_id' => $clubId,
            'documento_deportista' => (string) $student->numDocumento,
        ]);
        $parent->assignRole(Role::firstOrCreate(['name' => 'Padre', 'guard_name' => 'web']));
        $this->actingAs($parent);

        $privateView = app(PaymentController::class)->show($student);
        $this->assertTrue($privateView->getData()['sharedPsychologicalConclusionsByMonth']->isEmpty());

        $admin = User::factory()->create(['club_id' => $clubId]);
        $admin->assignRole(Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']));
        $this->actingAs($admin);
        $request = Request::create('/psychological-followups/evaluations', 'PATCH', [
            'share_conclusion_with_parent' => '1',
        ]);
        $request->setUserResolver(fn () => $admin);
        app(PsychologicalFollowupController::class)->updateConclusionSharing($request, $evaluation);
        view()->share('errors', new ViewErrorBag());
        $adminView = app(PsychologicalFollowupController::class)->show($student);
        $this->assertStringContainsString('Retirar de la línea de mensualidades', $adminView->render());

        $this->actingAs($parent);
        $view = app(PaymentController::class)->show($student);
        $conclusionsByMonth = $view->getData()['sharedPsychologicalConclusionsByMonth'];
        $conclusions = $conclusionsByMonth->get('2026-11');

        $this->assertCount(1, $conclusions);
        $this->assertSame('Conclusión general aprobada para compartir.', $conclusions->first()->conclusions);
        $renderedView = $view->render();
        $this->assertStringContainsString('Conclusión general aprobada para compartir.', $renderedView);
        $this->assertStringNotContainsString('Propuesta interna no compartida.', $renderedView);

        $professor = User::factory()->create(['club_id' => $clubId]);
        $professor->assignRole(Role::firstOrCreate(['name' => 'Profesor', 'guard_name' => 'web']));
        $this->actingAs($professor);
        $professorView = app(PaymentController::class)->show($student);

        $this->assertTrue($professorView->getData()['sharedPsychologicalConclusionsByMonth']->isEmpty());
    }

    private function makeStudent(int $clubId): Student
    {
        return Student::forceCreate([
            'club_id' => $clubId,
            'Photo' => '',
            'Categoria' => 'U10',
            'fechaInscripcion' => '2026-01-01',
            'nomDeportista' => 'Deportista de prueba',
            'numDocumento' => 123456789,
            'genero' => 'Masculino',
            'PesoDeportista' => 30,
            'EstaturaDeportista' => '1.40',
            'RHDeportista' => 'O+',
            'fechaNacimiento' => '2016-01-01',
            'Ciudad' => 'Ciudad de prueba',
            'Departamento' => 'Departamento de prueba',
            'EPS' => 'EPS de prueba',
            'Colegio' => 'Colegio de prueba',
            'Curso' => 'Quinto',
            'numTelefonico' => '3000000000',
            'direccionDeportista' => 'Dirección de prueba',
            'barrio' => 'Barrio de prueba',
            'localidad' => 'Localidad de prueba',
            'nombreMama' => 'Madre de prueba',
            'documentoMama' => 987654321,
            'telefonoMama' => '3000000001',
            'direccionMama' => 'Dirección de prueba',
            'nombrePapa' => 'Padre de prueba',
            'documentoPapa' => 987654322,
            'telefonoPapa' => '3000000002',
            'direccionPapa' => 'Dirección de prueba',
            'enfermedades' => 'Ninguna',
            'medicamento' => 'Ninguno',
            'lesion' => 'Ninguna',
            'Cirugia' => 'Ninguna',
        ]);
    }
}
