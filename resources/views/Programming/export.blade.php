<table class="table table-striped">
  <thead>
      <tr>
          <th scope="col"><b>{{ __('Record ID') }}</b></th>
          <th scope="col"><b>{{ __('Level') }}</b></th>
          <th scope="col"><b>{{ __('Enrollment Date') }}</b></th>
          <th scope="col"><b>{{ __('Student Name') }}</b></th>
          <th scope="col"><b>{{ __('Date of Birth') }}</b></th>
          <th scope="col"><b>{{ __('Gender') }}</b></th>
          <th scope="col"><b>{{ __('Student Age') }}</b></th>
          <th scope="col"><b>{{ __('Document Type') }}</b></th>
          <th scope="col"><b>{{ __('Document Number') }}</b></th>
          <th scope="col"><b>{{ __('Health Coverage Regime') }}</b></th>
          <th scope="col"><b>{{ __('Health Insurance Provider') }}</b></th>
          <th scope="col"><b>{{ __('Phone Number') }}</b></th>
          <th scope="col"><b>{{ __('Additional Phone 1') }}</b></th>
          <th scope="col"><b>{{ __('Additional Phone 2') }}</b></th>
          <th scope="col"><b>{{ __('Student Address') }}</b></th>
          <th scope="col"><b>{{ __('Neighborhood') }}</b></th>
          <th scope="col"><b>{{ __('Locality') }}</b></th>
          <th scope="col"><b>{{ __("Mother's Name") }}</b></th>
          <th scope="col"><b>{{ __("Mother's ID Number") }}</b></th>
          <th scope="col"><b>{{ __("Mother's Phone Number") }}</b></th>
          <th scope="col"><b>{{ __("Mother's Address") }}</b></th>
          <th scope="col"><b>{{ __("Mother's Email") }}</b></th>
          <th scope="col"><b>{{ __("Father's Name") }}</b></th>
          <th scope="col"><b>{{ __("Father's ID Number") }}</b></th>
          <th scope="col"><b>{{ __("Father's Phone Number") }}</b></th>
          <th scope="col"><b>{{ __("Father's Address") }}</b></th>
          <th scope="col"><b>{{ __("Father's Email") }}</b></th>
          <th scope="col"><b>{{ __('Primary Guardian Name') }}</b></th>
          <th scope="col"><b>{{ __('Primary Guardian ID Number') }}</b></th>
          <th scope="col"><b>{{ __('Primary Guardian Address') }}</b></th>
          <th scope="col"><b>{{ __('Primary Guardian Phone Number') }}</b></th>
          <th scope="col"><b>{{ __('Secondary Guardian Name') }}</b></th>
          <th scope="col"><b>{{ __('Secondary Guardian ID Number') }}</b></th>
          <th scope="col"><b>{{ __('Secondary Guardian Address') }}</b></th>
          <th scope="col"><b>{{ __('Secondary Guardian Phone Number') }}</b></th>
          <th scope="col"><b>{{ __('Tertiary Guardian Name') }}</b></th>
          <th scope="col"><b>{{ __('Tertiary Guardian ID Number') }}</b></th>
          <th scope="col"><b>{{ __('Tertiary Guardian Address') }}</b></th>
          <th scope="col"><b>{{ __('Tertiary Guardian Phone Number') }}</b></th>
      </tr>
  </thead>
  <tbody>
      @foreach($Students as $Student)
      <tr>
        <td>{{$Student->id}}</td>
        <td>{{$Student->nivel}}</td>
        <td>{{$Student->fechaMatricula}}</td>
        <td>{{$Student->nomAlumno}}</td>
        <td>{{$Student->fechaNacimiento}}</td>
        <td>{{$Student->genero}}</td>
        <td>{{$Student->EdadAlumno}}</td>
        <td>{{$Student->documentType}}</td>
        <td>{{$Student->numDocumento}}</td>
        <td>{{$Student->Esalud}}</td>
        <td>{{$Student->EPS}}</td>
        <td>{{$Student->numTelefonico}}</td>
        <td>{{$Student->numTelefonicoUno}}</td>
        <td>{{$Student->numTelefonicoDos}}</td>
        <td>{{$Student->direccionAlumno}}</td>
        <td>{{$Student->barrio}}</td>
        <td>{{$Student->localidad}}</td>
        <td>{{$Student->nombreMama}}</td>
        <td>{{$Student->documentoMama}}</td>
        <td>{{$Student->telefonoMama}}</td>
        <td>{{$Student->direccionMama}}</td>
        <td>{{$Student->correoMama}}</td>
        <td>{{$Student->nombrePapa}}</td>
        <td>{{$Student->documentoPapa}}</td>
        <td>{{$Student->telefonoPapa}}</td>
        <td>{{$Student->direccionPapa}}</td>
        <td>{{$Student->correoPapa}}</td>
        <td>{{$Student->nomPriRes}}</td>
        <td>{{$Student->docPriRes}}</td>
        <td>{{$Student->dirPriRes}}</td>
        <td>{{$Student->telPriRes}}</td>
        <td>{{$Student->nomSegRes}}</td>
        <td>{{$Student->docSegRes}}</td>
        <td>{{$Student->dirSegRes}}</td>
        <td>{{$Student->telSegRes}}</td>
        <td>{{$Student->nomTerRes}}</td>
        <td>{{$Student->docTerRes}}</td>
        <td>{{$Student->dirTerRes}}</td>
        <td>{{$Student->telTerRes}}</td>
      </tr>
      @endforeach
  </tbody>
</table>
