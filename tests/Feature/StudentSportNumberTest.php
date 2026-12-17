<?php

namespace Tests\Feature;

use App\Http\Requests\StoreStudentRequest;
use App\Models\Club;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StudentSportNumberTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_sport_number_must_be_unique_within_its_club(): void
    {
        $club = Club::create(['name' => 'Club A']);
        $this->makeStudent($club->id, 12);

        $request = new StoreStudentRequest;
        $request->setUserResolver(fn () => new User(['club_id' => $club->id]));
        $request->merge(['club_id' => $club->id]);

        $validator = Validator::make(
            ['numero_deportivo' => 12],
            $request->rules()
        );

        $this->assertTrue($validator->errors()->has('numero_deportivo'));
    }

    public function test_a_sport_number_can_be_reused_in_a_different_club(): void
    {
        $clubA = Club::create(['name' => 'Club A']);
        $clubB = Club::create(['name' => 'Club B']);
        $this->makeStudent($clubA->id, 12);

        $request = new StoreStudentRequest;
        $request->setUserResolver(fn () => new User(['club_id' => $clubB->id]));
        $request->merge(['club_id' => $clubB->id]);

        $validator = Validator::make(
            ['numero_deportivo' => 12],
            $request->rules()
        );

        $this->assertFalse($validator->errors()->has('numero_deportivo'));
    }

    public function test_the_database_rejects_a_duplicate_sport_number_in_the_same_club(): void
    {
        $club = Club::create(['name' => 'Club A']);
        $this->makeStudent($club->id, 12);

        $this->expectException(QueryException::class);
        $this->makeStudent($club->id, 12);
    }

    private function makeStudent(int $clubId, int $number): Student
    {
        return Student::forceCreate([
            'club_id' => $clubId,
            'Photo' => '',
            'Categoria' => 'U10',
            'numero_deportivo' => $number,
            'fechaInscripcion' => '2026-01-01',
            'nomDeportista' => 'Deportista de prueba',
            'numDocumento' => random_int(100000000, 999999999),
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
