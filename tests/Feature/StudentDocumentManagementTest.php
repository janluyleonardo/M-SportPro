<?php

namespace Tests\Feature;

use App\Models\Club;
use App\Models\Student;
use App\Models\StudentDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class StudentDocumentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_parent_can_upload_a_document_for_their_linked_student(): void
    {
        Storage::fake('local');
        $club = Club::create(['name' => 'Club A']);
        $student = $this->makeStudent($club, 123456789);
        $parent = $this->makeUser($club, 'Padre', '123456789');

        $response = $this->actingAs($parent)->post(route('my-student.documents.store'), [
            'document_type' => 'registro_civil',
            'file' => UploadedFile::fake()->create('registro.pdf', 100, 'application/pdf'),
        ]);

        $response->assertRedirect(route('my-student.documents.index'));
        $document = StudentDocument::firstOrFail();
        $this->assertSame($student->id, $document->student_id);
        $this->assertSame('pending', $document->status);
        $this->assertSame($parent->id, $document->uploaded_by);
        Storage::disk('local')->assertExists($document->file_path);
        $this->actingAs($parent)
            ->get(route('student-documents.download', $document))
            ->assertOk()
            ->assertDownload('registro.pdf');
    }

    public function test_parent_cannot_download_another_students_document(): void
    {
        Storage::fake('local');
        $club = Club::create(['name' => 'Club A']);
        $otherClub = Club::create(['name' => 'Club B']);
        $student = $this->makeStudent($club, 123456789);
        $otherStudent = $this->makeStudent($otherClub, 987654321);
        $parent = $this->makeUser($club, 'Padre', '123456789');
        $document = StudentDocument::create([
            'student_id' => $otherStudent->id,
            'document_type' => 'registro_civil',
            'file_path' => 'student-documents/private.pdf',
            'original_name' => 'private.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 100,
            'uploaded_by' => $parent->id,
            'status' => 'pending',
        ]);

        $this->actingAs($parent)
            ->get(route('student-documents.download', $document))
            ->assertForbidden();
    }

    public function test_staff_uploads_are_approved_and_can_review_parent_documents(): void
    {
        Storage::fake('local');
        $club = Club::create(['name' => 'Club A']);
        $student = $this->makeStudent($club, 123456789);
        $admin = $this->makeUser($club, 'Admin');
        $parent = $this->makeUser($club, 'Padre', '123456789');

        $this->actingAs($admin)->post(route('students.documents.store', $student), [
            'document_type' => 'certificado_eps',
            'file' => UploadedFile::fake()->create('eps.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('students.show', $student));

        $adminDocument = StudentDocument::firstOrFail();
        $this->assertSame('approved', $adminDocument->status);
        $this->assertSame($admin->id, $adminDocument->reviewed_by);

        $this->actingAs($parent)->post(route('my-student.documents.store'), [
            'document_type' => 'registro_civil',
            'file' => UploadedFile::fake()->create('registro.pdf', 100, 'application/pdf'),
        ]);
        $parentDocument = StudentDocument::where('status', 'pending')->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('student-documents.review', $parentDocument), ['status' => 'rejected'])
            ->assertSessionHasErrors('review_note');

        $this->actingAs($admin)
            ->patch(route('student-documents.review', $parentDocument), [
                'status' => 'rejected',
                'review_note' => 'El archivo no es legible.',
            ])
            ->assertRedirect(route('student-documents.pending'));

        $this->assertDatabaseHas('student_documents', [
            'id' => $parentDocument->id,
            'status' => 'rejected',
            'review_note' => 'El archivo no es legible.',
            'reviewed_by' => $admin->id,
        ]);
    }

    private function makeUser(Club $club, string $roleName, ?string $document = null): User
    {
        Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);

        $user = User::create([
            'name' => $roleName . ' de prueba',
            'email' => strtolower($roleName) . '-' . uniqid() . '@example.test',
            'password' => 'password',
            'club_id' => $club->id,
            'documento_deportista' => $document,
            'must_change_password' => false,
            'email_verified_at' => now(),
        ]);
        $user->assignRole($roleName);

        return $user;
    }

    private function makeStudent(Club $club, int $document): Student
    {
        return Student::forceCreate([
            'club_id' => $club->id,
            'Photo' => '',
            'Categoria' => 'U10',
            'fechaInscripcion' => '2026-01-01',
            'nomDeportista' => 'Deportista de prueba',
            'numDocumento' => $document,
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
