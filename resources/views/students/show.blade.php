<x-app-layout>
  <x-slot name="header">
          <h2 class="font-bold text-2xl text-gray-900 leading-tight tracking-tight">Ficha del deportista</h2>
  </x-slot>

        <div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="space-y-6">
              @if(session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
                  {{ session('success') }}
                </div>
              @endif

              @if($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                  <ul class="list-disc space-y-1 pl-5">
                    @foreach($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
              @endif

              <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="flex flex-col gap-5 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white p-6 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                  <div class="flex items-start gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-club-primary text-white shadow-sm">
                      <i class="bi bi-person-badge text-2xl"></i>
                    </div>
                    <div>
                      <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-xl font-black uppercase tracking-tight text-gray-900 sm:text-2xl">
                          {{ $student->nomDeportista }}
                        </h3>
                        <span class="rounded-full px-3 py-1 text-xs font-bold {{ $student->activo ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                          {{ $student->activo ? 'Activo' : 'Inactivo' }}
                        </span>
                      </div>
                      <p class="mt-1 text-sm text-gray-500">Información general del deportista</p>
                    </div>
                  </div>

                  <div class="flex flex-wrap gap-2">
                    <a href="{{ route('imprimir', $student) }}" target="_blank" class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:border-club-primary hover:text-club-primary">
                      <i class="bi bi-printer"></i>
                      Imprimir
                    </a>
                    <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-club-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:opacity-90">
                      <i class="bi bi-arrow-left"></i>
                      {{ __('Back to list') }}
                    </a>
                  </div>
                </div>

                <div class="grid gap-4 p-6 sm:grid-cols-2 sm:px-8 lg:grid-cols-4">
                  <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-500">Categoría</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $student->Categoria ?: '—' }}</p>
                  </div>
                  <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-500">Número deportivo</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $student->numero_deportivo ?: 'Sin asignar' }}</p>
                  </div>
                  <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-500">Fecha de inscripción</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $student->fechaInscripcion ?: '—' }}</p>
                  </div>
                  <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-500">Documento</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $student->numDocumento ?: '—' }}</p>
                  </div>
                </div>
              </section>

              @if(auth()->user()->hasAnyRole(['Admin', 'SubAdmin']))
                <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                  <div class="border-b border-gray-100 bg-gray-50/70 px-6 py-5 sm:px-8">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                      <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                          <i class="bi bi-folder2-open text-lg"></i>
                        </span>
                        <div>
                          <h3 class="text-lg font-bold text-gray-900">Documentos del deportista</h3>
                          <p class="text-sm text-gray-500">Los archivos se almacenan de forma privada.</p>
                        </div>
                      </div>
                      <a href="{{ route('student-documents.pending') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm transition hover:border-club-primary hover:text-club-primary">
                        <i class="bi bi-inbox"></i>
                        Revisar pendientes
                      </a>
                    </div>
                  </div>

                  <div class="p-6 sm:p-8">
                    <form method="POST" action="{{ route('students.documents.store', $student) }}" enctype="multipart/form-data" x-data="{ documentType: @js(old('document_type')) }" class="grid gap-4 rounded-xl border border-gray-100 bg-gray-50 p-4 sm:grid-cols-2 lg:grid-cols-4">
                      @csrf
                      <div>
                        <label for="document_type" class="mb-1.5 block text-sm font-semibold text-gray-700">Tipo de documento</label>
                        <select id="document_type" name="document_type" x-model="documentType" class="block w-full rounded-lg border-gray-300 bg-white text-sm shadow-sm focus:border-club-primary focus:ring-club-primary" required>
                          <option value="">Seleccione...</option>
                          @foreach(\App\Models\StudentDocument::TYPES as $value => $label)
                            <option value="{{ $value }}" @selected(old('document_type') === $value)>{{ $label }}</option>
                          @endforeach
                        </select>
                      </div>
                      <div x-show="documentType === 'otro'" x-cloak>
                        <label for="other_detail" class="mb-1.5 block text-sm font-semibold text-gray-700">Especifique “Otro”</label>
                        <input id="other_detail" name="other_detail" type="text" maxlength="100" value="{{ old('other_detail') }}" :required="documentType === 'otro'" :disabled="documentType !== 'otro'" class="block w-full rounded-lg border-gray-300 bg-white text-sm shadow-sm focus:border-club-primary focus:ring-club-primary">
                      </div>
                      <div>
                        <label for="document_file" class="mb-1.5 block text-sm font-semibold text-gray-700">Archivo</label>
                        <input id="document_file" name="file" type="file" accept=".pdf,.jpg,.jpeg,.png" required class="block w-full rounded-lg border border-gray-300 bg-white text-sm text-gray-600 file:mr-3 file:border-0 file:bg-gray-100 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-gray-700 hover:file:bg-gray-200">
                      </div>
                      <div class="flex items-end">
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-club-primary px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:opacity-90 lg:w-auto">
                          <i class="bi bi-cloud-arrow-up"></i>
                          Cargar y aprobar
                        </button>
                      </div>
                    </form>
                    <p class="mt-2 text-xs text-gray-500">PDF, JPG o PNG · máximo 10 MB. Los documentos que carga el administrador quedan aprobados automáticamente.</p>

                    <div class="mt-6 overflow-x-auto">
                      <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                        <thead class="bg-gray-50 text-xs font-bold uppercase tracking-wider text-gray-500">
                          <tr>
                            <th class="px-4 py-3">Documento</th>
                            <th class="px-4 py-3">Archivo</th>
                            <th class="px-4 py-3">Estado</th>
                            <th class="px-4 py-3">Cargado por</th>
                            <th class="px-4 py-3">Observación</th>
                          </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                          @forelse($studentDocuments as $document)
                            <tr class="hover:bg-gray-50">
                              <td class="px-4 py-3 font-medium text-gray-900">{{ $document->document_type_label }}{{ $document->other_detail ? ': '.$document->other_detail : '' }}</td>
                              <td class="px-4 py-3">
                                <a class="font-semibold text-club-primary hover:underline" href="{{ route('student-documents.download', $document) }}">{{ $document->original_name }}</a>
                              </td>
                              <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $document->status === 'approved' ? 'bg-green-100 text-green-800' : ($document->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                  {{ $document->status_label }}
                                </span>
                              </td>
                              <td class="px-4 py-3 text-gray-600">{{ $document->uploader->name ?? '—' }}</td>
                              <td class="px-4 py-3 text-gray-600">
                                @if($document->review_note)
                                  {{ $document->review_note }}
                                @elseif($document->reviewer)
                                  {{ $document->reviewer->name }} · {{ $document->reviewed_at?->format('d/m/Y H:i') }}
                                @else
                                  —
                                @endif
                              </td>
                            </tr>
                          @empty
                            <tr>
                              <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                <i class="bi bi-file-earmark-x mb-2 block text-2xl text-gray-300"></i>
                                Aún no hay documentos cargados para este deportista.
                              </td>
                            </tr>
                          @endforelse
                        </tbody>
                      </table>
                    </div>
                  </div>
                </section>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>
