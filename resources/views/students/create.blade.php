<x-app-layout>
  <style>
    [x-cloak] {
      display: none !important;
    }
  </style>
  <x-slot name="header">
    <div class="flex items-center space-x-3">
      <a href="{{ route('students.index') }}"
        class="header-back-button p-2 bg-gray-200 rounded-lg text-gray-700 hover:bg-gray-300 transition-colors">
        <i class="bi bi-arrow-left"></i> {{ __('Back') }}
      </a>
      <h2 class="font-bold text-2xl text-gray-900 leading-tight tracking-tight">
        {{ __('Add Athlete') }}
      </h2>
    </div>
  </x-slot>

  <div class="py-8">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">

        <form action="{{ route('students.store') }}" method="post" enctype="multipart/form-data" class="p-6 sm:p-8" novalidate
          x-data="{
            activeTab: '{{ $errors->any() ? 'athlete' : 'athlete' }}',
            submitting: false,
            athleteComplete: false,
            motherComplete: false,
            fatherComplete: false,
            medicalComplete: false,
            handleSubmit(event) {
              const invalidField = event.target.querySelector(':invalid');

              if (!invalidField) {
                this.submitting = true;
                return;
              }

              event.preventDefault();
              const section = invalidField.closest('[data-validation-tab]');
              if (section) {
                this.activeTab = section.dataset.validationTab;
              }

              showToast(invalidField.validationMessage || @js(__('Complete this field before continuing.')), 'error');

              this.$nextTick(() => {
                invalidField.focus({ preventScroll: true });
                invalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
              });
            }
        }" @submit="handleSubmit($event)">
          @csrf

          {{-- Mostrar errores de validación globales --}}
          @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
              <div class="flex items-center mb-2">
                <i class="bi bi-exclamation-triangle-fill text-red-500 mr-2"></i>
                <span class="font-semibold text-red-700">{{ __('Please correct the following errors:') }}</span>
              </div>
              <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          {{-- Mostrar mensaje de error del servidor (catch) --}}
          @if (session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl flex items-start space-x-3">
              <i class="bi bi-x-circle-fill text-red-500 text-lg mt-0.5"></i>
              <span class="text-sm text-red-700 font-medium">{{ session('error') }}</span>
            </div>
          @endif

          <!-- Progress/Tabs Bar -->
          <div class="flex border-b border-gray-200 mb-8 overflow-x-auto hide-scrollbar">
            <button type="button" @click="activeTab = 'athlete'"
              :class="{'border-club-primary text-club-primary': activeTab === 'athlete', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'athlete'}"
              class="whitespace-nowrap py-4 px-6 border-b-2 font-semibold text-sm transition-colors">
              <i class="bi bi-person-badge mr-2"></i> {{ __('Athlete') }}
            </button>
            <button type="button" @click="activeTab = 'mother'"
              :class="{'border-club-primary text-club-primary': activeTab === 'mother', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'mother'}"
              class="whitespace-nowrap py-4 px-6 border-b-2 font-semibold text-sm transition-colors">
              <i class="bi bi-person-hearts mr-2"></i> {{ __('Attendant') }}
            </button>
            <button type="button" @click="activeTab = 'father'"
              :class="{'border-club-primary text-club-primary': activeTab === 'father', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'father'}"
              class="whitespace-nowrap py-4 px-6 border-b-2 font-semibold text-sm transition-colors">
              <i class="bi bi-person-fill mr-2"></i> {{ __('Attendant 2') }}
            </button>
            <button type="button" @click="activeTab = 'medical'"
              :class="{'border-club-primary text-club-primary': activeTab === 'medical', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'medical'}"
              class="whitespace-nowrap py-4 px-6 border-b-2 font-semibold text-sm transition-colors">
              <i class="bi bi-clipboard2-pulse mr-2"></i> {{ __('Medical History') }}
            </button>
          </div>

          <!-- Tab Content: Athlete Information -->
          <div x-show="activeTab === 'athlete'" data-validation-tab="athlete" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            class="space-y-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">{{ __('Athlete Information') }}</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

              <!-- Foto -->
              <div class="lg:col-span-3" x-data="{
                  preview: '',
                  fileName: '',
                  isNew: false
              }">
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Photo') }} <span
                    class="text-red-500">*</span></label>

                <!-- Estado: Sin imagen -->
                <div x-show="!preview || preview === ''"
                  class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:border-club-primary/50 transition-colors bg-gray-50 cursor-pointer"
                  @click="$refs.photoInput.click()">
                  <div class="space-y-1 text-center">
                    <i class="bi bi-camera text-4xl text-gray-400"></i>
                    <div class="flex text-sm text-gray-600 justify-center">
                      <span class="font-medium text-club-primary hover:opacity-80">{{ __('Select Photo') }}</span>
                    </div>
                    <p class="text-xs text-gray-500">{{ __('PNG and JPG files up to 2 MB') }}</p>
                  </div>
                </div>

                <!-- Estado: Con imagen preview -->
                <div x-show="preview && preview !== ''" x-cloak
                  class="mt-1 flex items-center space-x-4 p-4 border-2 border-green-300 border-dashed rounded-xl bg-green-50/50">
                  <div class="h-20 w-20 rounded-2xl overflow-hidden border-2 border-white shadow-lg flex-shrink-0">
                    <img :src="preview" class="h-full w-full object-cover" alt="{{ __('Photo preview') }}">
                  </div>
                  <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-green-700 flex items-center">
                      <i class="bi bi-check-circle-fill mr-1.5"></i> {{ __('Image uploaded') }}
                    </p>
                    <p class="text-xs text-gray-500 truncate mt-0.5" x-text="fileName"></p>
                    <button type="button" @click="$refs.photoInput.click()"
                      class="mt-2 text-xs font-semibold text-club-primary hover:underline">
                      <i class="bi bi-arrow-repeat mr-1"></i> {{ __('Change photo') }}
                    </button>
                  </div>
                </div>

                <input x-ref="photoInput" name="Photo" type="file" accept="image/png, image/jpeg" class="hidden"
                  @change="
                          const file = $event.target.files[0];
                          if (file) {
                              fileName = file.name;
                              isNew = true;
                              const reader = new FileReader();
                              reader.onload = (e) => { preview = e.target.result; };
                              reader.readAsDataURL(file);
                          }
                       ">
              </div>

              @if(auth()->user()->is_super_admin && $clubs->isNotEmpty())
                <!-- Club Selection (Solo Super Admin) -->
                <div class="lg:col-span-3">
                  <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Club') }} <span
                      class="text-red-500">*</span></label>
                  <select name="club_id" required
                    class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-club-primary focus:ring focus:ring-club-primary/20 transition-all text-sm">
                    <option value="">{{ __('Select the club...') }}</option>
                    @foreach($clubs as $club)
                      <option value="{{ $club->id }}" {{ old('club_id') == $club->id ? 'selected' : '' }}>{{ $club->name }}
                      </option>
                    @endforeach
                  </select>
                </div>
              @endif

              <!-- Nombres -->
              <div class="lg:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Full Name') }} <span
                    class="text-red-500">*</span></label>
                <input type="text" name="nomDeportista" value="{{ old('nomDeportista') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-club-primary focus:ring focus:ring-club-primary/20 transition-all">
              </div>

              <!-- Documento -->
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Document Number') }} <span
                    class="text-red-500">*</span></label>
                <input type="number" name="numDocumento" value="{{ old('numDocumento') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div>

              <!-- Número deportivo -->
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Sport number') }}</label>
                <input type="number" name="numero_deportivo" value="{{ old('numero_deportivo') }}" min="0"
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
                @error('numero_deportivo')
                  <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">{{ __('Unique within the club; it is retained across all categories.') }}</p>
              </div>

              <!-- Fechas -->
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Birth date') }} <span
                    class="text-red-500">*</span></label>
                <input type="date" name="fechaNacimiento" value="{{ old('fechaNacimiento') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div>
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Registration date') }} <span
                    class="text-red-500">*</span></label>
                <input type="date" name="fechaInscripcion" value="{{ old('fechaInscripcion') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div>

              <!-- Categoria -->
              <div>
                <x-category-select
                    :categories="$categories"
                    name="Categoria"
                    :label="__('Category')"
                    required="true"
                    value="{{ old('Categoria') }}"
                    :placeholder="__('Search or choose a category...')"
                    inputClass="focus:border-blue-500 focus:ring focus:ring-blue-200"
                    hoverBgClass="hover:bg-blue-50 hover:text-blue-500"
                    selectedBgClass="bg-blue-50 text-blue-500"
                />
              </div>

              @role('Admin')
                <div class="flex items-center rounded-lg border border-amber-200 bg-amber-50 p-3">
                  <input type="hidden" name="becado" value="0">
                  <input type="checkbox" name="becado" value="1" id="becado" {{ old('becado') ? 'checked' : '' }} class="rounded border-amber-300 text-amber-600 focus:ring-amber-500">
                  <label for="becado" class="ml-2 text-sm font-bold text-amber-800">{{ __('Scholarship athlete') }}</label>
                </div>
              @endrole

              <!-- Género -->
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('Gender') }} <span
                    class="text-red-500">*</span></label>
                <div class="flex space-x-4">
                  <label
                    class="flex items-center space-x-2 cursor-pointer p-2 border border-gray-200 rounded-lg hover:bg-gray-50 flex-1 justify-center">
                    <input type="radio" name="genero" value="Masculino" required {{ old('genero') == 'Masculino' ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500 border-gray-300">
                    <span class="text-sm font-medium text-gray-700"><i class="bi bi-gender-male text-blue-500 mr-1"></i>
                      {{ __('Male') }}</span>
                  </label>
                  <label
                    class="flex items-center space-x-2 cursor-pointer p-2 border border-gray-200 rounded-lg hover:bg-gray-50 flex-1 justify-center">
                    <input type="radio" name="genero" value="Femenino" required {{ old('genero') == 'Femenino' ? 'checked' : '' }} class="text-pink-600 focus:ring-pink-500 border-gray-300">
                    <span class="text-sm font-medium text-gray-700"><i
                        class="bi bi-gender-female text-pink-500 mr-1"></i> {{ __('Female') }}</span>
                  </label>
                </div>
              </div>

              <!-- Físico -->
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Weight (kg)') }} <span
                    class="text-red-500">*</span></label>
                <input type="number" step="10" name="PesoDeportista" value="{{ old('PesoDeportista') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div>
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Athlete height (cm)') }} <span
                    class="text-red-500">*</span></label>
                <div class="flex space-x-2">
                  <input type="number" step="1" name="EstaturaDeportista" value="{{ old('EstaturaDeportista') }}"
                    required
                    class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
                  <input type="text" name="RHDeportista" value="{{ old('RHDeportista') }}" placeholder="{{ __('Blood type (RH)') }}" required
                    class="block w-24 rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
                </div>
              </div>

              <!-- Ubicación -->
              <div class="lg:col-span-3">
                <h4 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-3 mt-4">{{ __('Location and contact') }}</h4>
              </div>

              <div class="lg:col-span-3">
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Address') }} <span
                    class="text-red-500">*</span></label>
                <input type="text" name="direccionDeportista" value="{{ old('direccionDeportista') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Neighborhood') }} <span
                    class="text-red-500">*</span></label>
                <input type="text" name="barrio" value="{{ old('barrio') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div>
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Locality') }} <span
                    class="text-red-500">*</span></label>
                <input type="text" name="localidad" value="{{ old('localidad') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div>
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('City') }} <span
                    class="text-red-500">*</span></label>
                <input type="text" name="Ciudad" value="{{ old('Ciudad') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Primary phone') }} <span
                    class="text-red-500">*</span></label>
                <input type="number" name="numTelefonico" value="{{ old('numTelefonico') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div>
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Optional phone 1') }}</label>
                <input type="number" name="numTelefonicoUno" value="{{ old('numTelefonicoUno') }}"
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div>
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Optional phone 2') }}</label>
                <input type="number" name="numTelefonicoDos" value="{{ old('numTelefonicoDos') }}"
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div>

              <!-- Otros se coentan por solicitud del usuario ya que se hacen innecesarios estos datos-->
              <!-- <div class="lg:col-span-3">
                <h4 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-3 mt-4">Académico & Salud
                </h4>
              </div> -->

              <!-- <div class="lg:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Colegio <span
                    class="text-red-500">*</span></label>
                <input type="text" name="Colegio" value="{{ old('Colegio') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div> -->
              <!-- <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Curso <span
                    class="text-red-500">*</span></label>
                <input type="number" name="Curso" value="{{ old('Curso') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div> -->
              <!-- <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Departamento</label>
                <input type="text" name="Departamento" value="{{ old('Departamento') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div> -->
              <!-- <div class="lg:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-1">EPS <span
                    class="text-red-500">*</span></label>
                <input type="text" name="EPS" value="{{ old('EPS') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div> -->

            </div>

            <div class="mt-8 flex justify-end">
              <button type="button" @click="activeTab = 'mother'; window.scrollTo(0,0);"
                class="inline-flex items-center px-6 py-3 bg-club-primary border border-transparent rounded-lg font-semibold text-white hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-club-primary focus:ring-offset-2 transition-colors">
                {{ __('Next: Attendant') }} <i class="bi bi-arrow-right ml-2"></i>
              </button>
            </div>
          </div>

          <!-- Tab Content: Mother Information -->
          <div x-show="activeTab === 'mother'" data-validation-tab="mother" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            style="display: none;" class="space-y-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">{{ __('Attendant information') }}</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Full name') }} <span
                    class="text-red-500">*</span></label>
                <input type="text" name="nombreMama" value="{{ old('nombreMama') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-pink-500 focus:ring focus:ring-pink-200 transition-all">
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Document Number') }} <span
                    class="text-red-500">*</span></label>
                <input type="number" name="documentoMama" value="{{ old('documentoMama') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-pink-500 focus:ring focus:ring-pink-200 transition-all">
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Phone') }} <span
                    class="text-red-500">*</span></label>
                <input type="number" name="telefonoMama" value="{{ old('telefonoMama') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-pink-500 focus:ring focus:ring-pink-200 transition-all">
              </div>

              <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Email') }} <span
                    class="text-red-500">*</span></label>
                <input type="email" name="correoMama" value="{{ old('correoMama') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-pink-500 focus:ring focus:ring-pink-200 transition-all">
              </div>

              <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Address') }} <span
                    class="text-red-500">*</span></label>
                <input type="text" name="direccionMama" value="{{ old('direccionMama') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-pink-500 focus:ring focus:ring-pink-200 transition-all">
              </div>
            </div>

            <div class="mt-8 flex justify-between">
              <button type="button" @click="activeTab = 'athlete'; window.scrollTo(0,0);"
                class="inline-flex items-center px-6 py-3 bg-white border border-gray-300 rounded-lg font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                <i class="bi bi-arrow-left mr-2"></i> {{ __('Back') }}
              </button>
              <button type="button" @click="activeTab = 'father'; window.scrollTo(0,0);"
                class="inline-flex items-center px-6 py-3 bg-gray-800 border border-transparent rounded-lg font-semibold text-white hover:bg-gray-700 transition-colors">
                {{ __('Next: Attendant 2') }} <i class="bi bi-arrow-right ml-2"></i>
              </button>
            </div>
          </div>

          <!-- Tab Content: Father Information -->
          <div x-show="activeTab === 'father'" data-validation-tab="father" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            style="display: none;" class="space-y-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">{{ __('Attendant 2 information') }}</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Full name') }}</label>
                <input type="text" name="nombrePapa" value="{{ old('nombrePapa') }}"
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Document Number') }}</label>
                <input type="number" name="documentoPapa" value="{{ old('documentoPapa') }}"
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Phone') }}</label>
                <input type="number" name="telefonoPapa" value="{{ old('telefonoPapa') }}"
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div>

              <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Email') }}</label>
                <input type="email" name="correoPapa" value="{{ old('correoPapa') }}"
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div>

              <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Address') }}</label>
                <input type="text" name="direccionPapa" value="{{ old('direccionPapa') }}"
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all">
              </div>
            </div>

            <div class="mt-8 flex justify-between">
              <button type="button" @click="activeTab = 'mother'; window.scrollTo(0,0);"
                class="inline-flex items-center px-6 py-3 bg-white border border-gray-300 rounded-lg font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                <i class="bi bi-arrow-left mr-2"></i> {{ __('Back') }}
              </button>
              <button type="button" @click="activeTab = 'medical'; window.scrollTo(0,0);"
                class="inline-flex items-center px-6 py-3 bg-gray-800 border border-transparent rounded-lg font-semibold text-white hover:bg-gray-700 transition-colors">
                {{ __('Next: Medical History') }} <i class="bi bi-arrow-right ml-2"></i>
              </button>
            </div>
          </div>

          <!-- Tab Content: Medical History -->
          <div x-show="activeTab === 'medical'" data-validation-tab="medical" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            style="display: none;" class="space-y-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">{{ __('Athlete medical history') }}</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-red-50 p-6 rounded-xl border border-red-100">

              <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-800 mb-1">{{ __('Existing medical conditions') }} <span
                    class="text-red-500">*</span></label>
                <input type="text" name="enfermedades" value="{{ old('enfermedades') }}"
                  placeholder="{{ __('Example: Asthma, none...') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring focus:ring-red-200 transition-all">
              </div>

              <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-800 mb-1">{{ __('Current medications') }} <span
                    class="text-red-500">*</span></label>
                <input type="text" name="medicamento" value="{{ old('medicamento') }}"
                  placeholder="{{ __('Example: Inhaler, none...') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring focus:ring-red-200 transition-all">
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-800 mb-1">{{ __('Congenital injuries?') }} <span
                    class="text-red-500">*</span></label>
                <input type="text" name="lesion" value="{{ old('lesion') }}" placeholder="{{ __('Example: Yes (specify), no') }}"
                  required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring focus:ring-red-200 transition-all">
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-800 mb-1">{{ __('Previous surgeries?') }} <span
                    class="text-red-500">*</span></label>
                <input type="text" name="Cirugia" value="{{ old('Cirugia') }}" placeholder="{{ __('Example: Appendicitis, no') }}"
                  required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring focus:ring-red-200 transition-all">
              </div>

              <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-800 mb-1">{{ __('Physical impediments for sports?') }}
                  <span class="text-red-500">*</span></label>
                <input type="text" name="impedimento" value="{{ old('impedimento') }}" placeholder="{{ __('Example: None') }}"
                  required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring focus:ring-red-200 transition-all">
              </div>

              <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-800 mb-1">{{ __('Musculoskeletal injuries?') }} <span
                    class="text-red-500">*</span></label>
                <input type="text" name="lesionOM" value="{{ old('lesionOM') }}"
                  placeholder="{{ __('Example: Right ankle sprain, none') }}" required
                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring focus:ring-red-200 transition-all">
              </div>

            </div>

            <div
              class="mt-8 pt-6 border-t border-gray-200 flex justify-between items-center bg-gray-50 -mx-6 -mb-6 p-6 rounded-b-2xl">
              <button type="button" @click="activeTab = 'father'; window.scrollTo(0,0);"
                class="inline-flex items-center px-6 py-3 bg-white border border-gray-300 rounded-lg font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                <i class="bi bi-arrow-left mr-2"></i> {{ __('Back') }}
              </button>
              <button type="submit" :disabled="submitting"
                :class="submitting ? 'opacity-75 cursor-not-allowed' : 'hover:scale-105'"
                class="inline-flex items-center px-8 py-4 bg-club-primary border border-transparent rounded-xl font-bold text-lg text-white hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-club-primary focus:ring-offset-2 transition-all shadow-lg">
                <template x-if="!submitting">
                  <i class="bi bi-check2-circle mr-2 text-2xl"></i>
                </template>
                <template x-if="submitting">
                  <svg class="animate-spin -ml-1 mr-2 h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                  </svg>
                </template>
                <span x-text="submitting ? @js(__('Saving...')) : @js(__('Add Athlete'))"></span>
              </button>
            </div>
          </div>

        </form>
      </div>
    </div>
  </div>
</x-app-layout>
