<x-general-layout>
  <x-slot name="header">
    <div class="container">
      <div class="row">
        <div class="col-md-1">
          <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
        </div>
        <div class="col-md-11">
          <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <x-navbarMain/>
          </h2>
        </div>
      </div>
    </div>
  </x-slot>
  <div class="py-3">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <div class="mt-3 text-gray-500">
                {{ __('Announcements')}}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</x-general-layout>
