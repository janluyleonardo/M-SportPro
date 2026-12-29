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
                <table class="table table-striped table-hover">
                  <thead>
                    <tr>
                      <th>{{ __('Tournament') }}</th>
                      <th>{{ __('Court') }}</th>
                      <th>{{ __('Date') }}</th>
                      <th>{{ __('Time') }}</th>
                      <th>{{ __('Category') }}</th>
                      <th>{{ __('Home Team') }}</th>
                      <th>{{ __('Away Team') }}</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($programming as $item)
                    <tr>
                      <td>{{Str::title($item->torneo)}}</td>
                      <td>{{$item->cancha}}</td>
                      <td>{{$item->fecha}}</td>
                      <td>{{$item->hora}}</td>
                      <td>{{$item->categoria}}</td>
                      <td>{{$item->eLocal}}</td>
                      <td>{{$item->eVisitante}}</td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</x-general-layout>
