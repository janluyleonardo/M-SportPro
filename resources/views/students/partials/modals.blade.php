<!-- Alpine View Modal -->
<div x-show="showModal" class="fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
  <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
    <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="showModal = false" aria-hidden="true"></div>
    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
    <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
      <div class="max-h-[90vh] overflow-y-auto bg-white px-4 pt-5 pb-4 sm:p-8">
        <div class="sm:flex sm:items-start">
          <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
            <div class="flex justify-between items-center border-b border-gray-100 pb-4 mb-6">
              <h3 class="text-2xl font-bold text-gray-900" id="modal-title">
                {{ Str::upper($student->nomDeportista) }}
              </h3>
              <button @click="showModal = false" aria-label="{{ __('Close') }}" class="text-gray-400 hover:text-gray-500 bg-gray-50 hover:bg-gray-100 p-2 rounded-full transition-colors">
                <i class="bi bi-x-lg"></i>
              </button>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm mb-6">
              <!-- Athlete Info -->
              <div class="bg-gray-50 p-5 rounded-xl border border-gray-100 h-full">
                <h4 class="font-bold text-club-primary mb-4 uppercase text-xs tracking-wider flex items-center">
                    <i class="bi bi-person-badge mr-2"></i> {{ __('Personal information') }}
                </h4>
                @if($student->Photo)
                  <div class="mb-5 flex justify-center">
                    <img src="{{ asset($student->Photo) }}" class="h-32 w-32 rounded-2xl object-cover shadow-lg border-2 border-white ring-1 ring-gray-200" alt="{{ $student->nomDeportista }}">
                  </div>
                @endif
                <div class="grid grid-cols-2 gap-x-4 gap-y-3 text-gray-700">
                  <div class="border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Category') }}</span> <span class="font-semibold text-sm break-all">{{ $student->Categoria }}</span></div>
                <div class="border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Jersey number') }}</span> <span class="font-semibold text-sm break-all">{{ $student->numero_deportivo ?? __('Unassigned') }}</span></div>
                  <div class="border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Document') }}</span> <span class="font-semibold text-sm break-all">{{ $student->numDocumento }}</span></div>
                <div class="border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Registration') }}</span> <span class="font-semibold text-sm break-all">{{ $student->fechaInscripcion ?: '—' }}</span></div>
                  <div class="border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Birth date') }}</span> <span class="font-semibold text-sm break-all">{{ $student->fechaNacimiento }}</span></div>
                  <div class="border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Gender') }}</span> <span class="font-semibold text-sm break-all">{{ $student->genero }}</span></div>
                  <div class="border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Blood type (RH)') }}</span> <span class="font-semibold text-sm break-all">{{ $student->RHDeportista }}</span></div>
                  <div class="border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Weight') }}</span> <span class="font-semibold text-sm break-all">{{ $student->PesoDeportista }} kg</span></div>
                  <div class="col-span-2"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Athlete height') }}</span> <span class="font-semibold text-sm break-all">{{ $student->EstaturaDeportista }} cm</span></div>
                </div>
              </div>
              
              <!-- Contact Info -->
              <div class="bg-gray-50 p-5 rounded-xl border border-gray-100 h-full">
                <h4 class="font-bold text-club-primary mb-4 uppercase text-xs tracking-wider flex items-center">
                    <i class="bi bi-geo-alt-fill mr-2"></i> {{ __('Contact & Location') }}
                </h4>
                <div class="grid grid-cols-2 gap-x-4 gap-y-3 text-gray-700">
                  <div class="border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('City') }}</span> <span class="font-semibold text-sm break-all">{{ $student->Ciudad }}</span></div>
                  <div class="border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Department') }}</span> <span class="font-semibold text-sm break-all">{{ $student->Departamento ?: '—' }}</span></div>
                  <div class="border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Phone') }}</span> <span class="font-semibold text-sm break-all">{{ $student->numTelefonico }}</span></div>
                  <div class="border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Additional phone') }}</span> <span class="font-semibold text-sm break-all">{{ $student->numTelefonicoUno ?: '—' }}</span></div>
                  <div class="border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Additional phone') }}</span> <span class="font-semibold text-sm break-all">{{ $student->numTelefonicoDos ?: '—' }}</span></div>
                  <div class="col-span-2 border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Locality') }}</span> <span class="font-semibold text-sm break-words whitespace-normal">{{ $student->localidad }}</span></div>
                  <div class="col-span-2 border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Neighborhood') }}</span> <span class="font-semibold text-sm break-words whitespace-normal">{{ $student->barrio }}</span></div>
                  <div class="col-span-2 border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Address') }}</span> <span class="font-semibold text-sm break-words whitespace-normal">{{ $student->direccionDeportista }}</span></div>
                  <div class="col-span-2 border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('School') }}</span> <span class="font-semibold text-sm break-words whitespace-normal">{{ $student->Colegio }}</span></div>
                  <div class="col-span-2 border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Grade') }}</span> <span class="font-semibold text-sm break-words whitespace-normal">{{ $student->Curso ?: '—' }}</span></div>
                  <div class="col-span-2"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Health Insurance Provider') }}</span> <span class="font-semibold text-sm break-words whitespace-normal">{{ $student->EPS }}</span></div>
                </div>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm mt-6">
              <div class="bg-gray-50 p-5 rounded-xl border border-gray-100">
                <h4 class="font-bold text-club-primary mb-4 uppercase text-xs tracking-wider flex items-center">
                  <i class="bi bi-person-heart mr-2"></i> {{ __('Mother / guardian') }}
                </h4>
                <div class="grid grid-cols-2 gap-x-4 gap-y-3 text-gray-700">
                  <div class="col-span-2 border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Name') }}</span> <span class="font-semibold text-sm break-words">{{ $student->nombreMama ?: '—' }}</span></div>
                  <div class="border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Document') }}</span> <span class="font-semibold text-sm break-all">{{ $student->documentoMama ?: '—' }}</span></div>
                  <div class="border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Phone') }}</span> <span class="font-semibold text-sm break-all">{{ $student->telefonoMama ?: '—' }}</span></div>
                  <div class="col-span-2 border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Address') }}</span> <span class="font-semibold text-sm break-words">{{ $student->direccionMama ?: '—' }}</span></div>
                  <div class="col-span-2"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Email') }}</span> <span class="font-semibold text-sm break-words">{{ $student->correoMama ?: '—' }}</span></div>
                </div>
              </div>

              <div class="bg-gray-50 p-5 rounded-xl border border-gray-100">
                <h4 class="font-bold text-club-primary mb-4 uppercase text-xs tracking-wider flex items-center">
                  <i class="bi bi-person-heart mr-2"></i> {{ __('Father / guardian') }}
                </h4>
                <div class="grid grid-cols-2 gap-x-4 gap-y-3 text-gray-700">
                  <div class="col-span-2 border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Name') }}</span> <span class="font-semibold text-sm break-words">{{ $student->nombrePapa ?: '—' }}</span></div>
                  <div class="border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Document') }}</span> <span class="font-semibold text-sm break-all">{{ $student->documentoPapa ?: '—' }}</span></div>
                  <div class="border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Phone') }}</span> <span class="font-semibold text-sm break-all">{{ $student->telefonoPapa ?: '—' }}</span></div>
                  <div class="col-span-2 border-b border-gray-200/50 pb-1"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Address') }}</span> <span class="font-semibold text-sm break-words">{{ $student->direccionPapa ?: '—' }}</span></div>
                  <div class="col-span-2"><span class="block text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ __('Email') }}</span> <span class="font-semibold text-sm break-words">{{ $student->correoPapa ?: '—' }}</span></div>
                </div>
              </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100">
                <a href="{{ route('imprimir', $student) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors shadow-sm">
                    <i class="bi bi-printer-fill mr-2"></i> {{ __('Print Registration') }}
                </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@role('Admin')
  <!-- Alpine Delete Modal -->
  <div x-show="deleteModal" class="fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
      <div x-show="deleteModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="deleteModal = false" aria-hidden="true"></div>
      <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
      <div x-show="deleteModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
          <div class="sm:flex sm:items-start">
            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
              <i class="bi bi-exclamation-triangle text-red-600 text-xl"></i>
            </div>
            <div class="mt-3 w-0 min-w-0 flex-1 text-center sm:mt-0 sm:ml-4 sm:text-left">
              <h3 class="text-lg leading-6 font-bold text-gray-900" id="modal-title">
                {{ __('Deactivate athlete') }}
              </h3>
              <div class="mt-2 w-full min-w-0">
                <p class="w-full min-w-0 whitespace-normal text-sm text-gray-500 break-words" style="overflow-wrap: anywhere;">
                  {{ __('Are you sure you want to deactivate') }} <strong class="block break-words text-gray-900">{{ Str::upper($student->nomDeportista) }}</strong>? {{ __('The record and its history will be kept, and you can reactivate it later.') }}
                </p>
              </div>
            </div>
          </div>
        </div>
        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-100">
          <form action="{{ route('students.destroy', $student) }}" method="post" class="inline-block w-full sm:w-auto">
            @csrf
            @method('delete')
            <button type="submit" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
              {{ __('Deactivate athlete') }}
            </button>
          </form>
          <button @click="deleteModal = false" type="button" class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
            {{ __('Cancel') }}
          </button>
        </div>
      </div>
    </div>
  </div>
@endrole
