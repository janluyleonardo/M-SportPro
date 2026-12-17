<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class StudentDocumentController extends Controller
{
    public function indexForParent(): View
    {
        $student = $this->linkedStudent();
        $documents = $student
            ? $student->documents()->with(['uploader', 'reviewer'])->latest()->get()
            : collect();

        return view('student-documents.mine', [
            'student' => $student,
            'documents' => $documents,
            'documentTypes' => StudentDocument::TYPES,
        ]);
    }

    public function storeForParent(Request $request): RedirectResponse
    {
        $student = $this->linkedStudent();
        abort_unless($student, 403, 'Tu cuenta no tiene un deportista vinculado en este club.');

        $validated = $this->validateUpload($request);
        $this->persistUpload($request, $student, $validated, 'pending', null);

        return redirect()->route('my-student.documents.index')
            ->with('success', 'Documento cargado. Quedó pendiente de revisión.');
    }

    public function storeForStaff(Request $request, Student $student): RedirectResponse
    {
        $this->authorizeStaffStudent($student);
        $validated = $this->validateUpload($request);
        $this->persistUpload($request, $student, $validated, 'approved', auth()->id());

        return redirect()->route('students.show', $student)
            ->with('success', 'Documento cargado y aprobado.');
    }

    public function pending(): View
    {
        $documents = StudentDocument::query()
            ->with(['student', 'uploader'])
            ->where('status', 'pending')
            ->whereHas('student')
            ->latest()
            ->paginate(15);

        return view('student-documents.pending', compact('documents'));
    }

    public function review(Request $request, StudentDocument $document): RedirectResponse
    {
        $student = Student::withoutGlobalScopes()->findOrFail($document->student_id);
        $this->authorizeStaffStudent($student);

        if ($document->status !== 'pending') {
            abort(409, 'Este documento ya fue revisado.');
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
            'review_note' => [
                Rule::requiredIf($request->input('status') === 'rejected'),
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'review_note.required' => 'Indica el motivo del rechazo.',
        ]);

        $document->update([
            'status' => $validated['status'],
            'review_note' => $validated['review_note'] ?? null,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return redirect()->route('student-documents.pending')
            ->with('success', 'La revisión del documento fue guardada.');
    }

    public function download(StudentDocument $document)
    {
        $document->loadMissing('student');
        $user = auth()->user();

        if ($user->hasAnyRole(['Admin', 'SubAdmin'])) {
            $student = Student::withoutGlobalScopes()->findOrFail($document->student_id);
            $this->authorizeStaffStudent($student);
        } elseif ($user->hasRole('Padre')) {
            $linkedStudent = $this->linkedStudent();
            abort_unless(
                $linkedStudent && (int) $linkedStudent->getKey() === (int) $document->student_id,
                403,
                'No tienes permiso para consultar este documento.'
            );
        } else {
            abort(403, 'No tienes permiso para consultar este documento.');
        }

        $disk = Storage::disk('local');
        abort_unless($disk->exists($document->file_path), 404, 'El archivo no está disponible.');

        return $disk->download($document->file_path, $document->original_name, [
            'Content-Type' => $document->mime_type,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function linkedStudent(): ?Student
    {
        $user = auth()->user();
        if (!$user->club_id || !$user->documento_deportista) {
            return null;
        }

        return Student::query()
            ->where('club_id', $user->club_id)
            ->where('numDocumento', $user->documento_deportista)
            ->first();
    }

    private function authorizeStaffStudent(Student $student): void
    {
        $user = auth()->user();
        abort_unless(
            $user->is_super_admin || $user->club_id === $student->club_id,
            403,
            'No tienes permiso para gestionar documentos de este deportista.'
        );
    }

    private function validateUpload(Request $request): array
    {
        return $request->validate([
            'document_type' => ['required', Rule::in(array_keys(StudentDocument::TYPES))],
            'other_detail' => [
                Rule::requiredIf($request->input('document_type') === 'otro'),
                'nullable',
                'string',
                'max:100',
            ],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ], [
            'document_type.required' => 'Selecciona el tipo de documento.',
            'other_detail.required' => 'Describe el documento seleccionado como “Otro”.',
            'file.required' => 'Selecciona un archivo para cargar.',
            'file.mimes' => 'El archivo debe ser PDF, JPG o PNG.',
            'file.max' => 'El archivo no puede superar los 10 MB.',
        ]);
    }

    private function persistUpload(
        Request $request,
        Student $student,
        array $validated,
        string $status,
        ?int $reviewedBy
    ): StudentDocument {
        $file = $request->file('file');
        $path = $file->store('student-documents/' . $student->id, 'local');
        if (!is_string($path) || $path === '') {
            throw new RuntimeException('No fue posible guardar el archivo del documento.');
        }

        try {
            return StudentDocument::create([
                'student_id' => $student->id,
                'document_type' => $validated['document_type'],
                'other_detail' => $validated['other_detail'] ?? null,
                'file_path' => $path,
                'original_name' => Str::limit($file->getClientOriginalName(), 255, ''),
                'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                'file_size' => $file->getSize(),
                'uploaded_by' => auth()->id(),
                'status' => $status,
                'reviewed_by' => $reviewedBy,
                'reviewed_at' => $reviewedBy ? now() : null,
            ]);
        } catch (Throwable $exception) {
            if (!Storage::disk('local')->delete($path)) {
                Log::error('Could not remove an uploaded student document after a database error.', [
                    'student_id' => $student->id,
                    'file_path' => $path,
                ]);
            }

            throw $exception;
        }
    }
}
