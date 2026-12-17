<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Student;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        // Crear el club requerido para la validación
        $club = \App\Models\Club::create([
            'name' => 'Test Club',
            'is_active' => true,
        ]);

        // Crear el rol Padre requerido al registrar el usuario
        \Spatie\Permission\Models\Role::create(['name' => 'Padre']);

        Student::forceCreate([
            'club_id' => $club->id,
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

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'club_id' => $club->id,
            'documento_deportista' => '123456789',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }
}
