<?php

namespace Tests\Feature;

use App\Http\Controllers\StudentsController;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDeactivationAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_deactivation_records_the_actor_and_timestamp_and_reactivation_keeps_the_last_deactivation(): void
    {
        $actor = User::factory()->create(['name' => 'Admin de prueba']);
        $student = $this->makeStudent();
        $student->refresh();
        $this->actingAs($actor);
        $deactivatedAt = now()->startOfSecond();
        $this->travelTo($deactivatedAt);

        $controller = app(StudentsController::class);
        $controller->destroy($student);

        $student->refresh();
        $this->assertFalse($student->activo);
        $this->assertSame($deactivatedAt->toDateTimeString(), $student->deactivated_at->toDateTimeString());
        $this->assertSame($actor->id, $student->deactivated_by);
        $this->assertSame('Admin de prueba', $student->deactivatedBy->name);

        $controller->activate($student);

        $student->refresh();
        $this->assertTrue($student->activo);
        $this->assertSame($deactivatedAt->toDateTimeString(), $student->deactivated_at->toDateTimeString());
        $this->assertSame($actor->id, $student->deactivated_by);
    }

    private function makeStudent(): Student
    {
        return Student::forceCreate([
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
