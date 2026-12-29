<table class="table table-striped">
  <thead>
      <tr>
          <th scope="col"><b>{{ __('Record ID') }}</b></th>
          <th scope="col"><b>{{ __('Category') }}</b></th>
          <th scope="col"><b>{{ __('Sport number') }}</b></th>
          <th scope="col"><b>{{ __('Enrollment Date') }}</b></th>
          <th scope="col"><b>{{ __('Athlete name') }}</b></th>
          <th scope="col"><b>{{ __('Status') }}</b></th>
          <th scope="col"><b>{{ __('Document Number') }}</b></th>
          <th scope="col"><b>{{ __('Gender') }}</b></th>
          <th scope="col"><b>{{ __('Weight') }}</b></th>
          <th scope="col"><b>{{ __('Athlete height') }}</b></th>
          <th scope="col"><b>{{ __('Blood type (RH)') }}</b></th>
          <th scope="col"><b>{{ __('Birth date') }}</b></th>
          <th scope="col"><b>{{ __('City') }}</b></th>
          <th scope="col"><b>{{ __('Department') }}</b></th>
          <th scope="col"><b>{{ __('Health Insurance Provider') }}</b></th>
          <th scope="col"><b>{{ __('School') }}</b></th>
          <th scope="col"><b>{{ __('Grade') }}</b></th>
          <th scope="col"><b>{{ __('Phone') }}</b></th>
          <th scope="col"><b>{{ __('Additional Phone 1') }}</b></th>
          <th scope="col"><b>{{ __('Additional Phone 2') }}</b></th>
          <th scope="col"><b>{{ __('Address') }}</b></th>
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
          <th scope="col"><b>{{ __('Medical conditions') }}</b></th>
          <th scope="col"><b>{{ __('Medication') }}</b></th>
          <th scope="col"><b>{{ __('Injury') }}</b></th>
          <th scope="col"><b>{{ __('Surgery') }}</b></th>
          <th scope="col"><b>{{ __('Physical impediment') }}</b></th>
          <th scope="col"><b>{{ __('Musculoskeletal injury') }}</b></th>
          <th scope="col"><b>{{ __('Balance') }}</b></th>
      </tr>
  </thead>
  <tbody>
      @foreach($Students as $Student)
      <tr>
          <td>{{ $Student->id }}</td>
          <td>{{ $Student->Categoria }}</td>
          <td>{{ $Student->numero_deportivo }}</td>
          <td>{{ $Student->fechaInscripcion }}</td>
          <td>{{ $Student->nomDeportista }}</td>
          <td>{{ $Student->activo ? __('Active status') : __('Inactive status') }}</td>
          <td>{{ $Student->numDocumento }}</td>
          <td>{{ $Student->genero }}</td>
          <td>{{ $Student->PesoDeportista }}</td>
          <td>{{ $Student->EstaturaDeportista }}</td>
          <td>{{ $Student->RHDeportista }}</td>
          <td>{{ $Student->fechaNacimiento }}</td>
          <td>{{ $Student->Ciudad }}</td>
          <td>{{ $Student->Departamento }}</td>
          <td>{{ $Student->EPS }}</td>
          <td>{{ $Student->Colegio }}</td>
          <td>{{ $Student->Curso }}</td>
          <td>{{ $Student->numTelefonico }}</td>
          <td>{{ $Student->numTelefonicoUno }}</td>
          <td>{{ $Student->numTelefonicoDos }}</td>
          <td>{{ $Student->direccionDeportista }}</td>
          <td>{{ $Student->barrio }}</td>
          <td>{{ $Student->localidad }}</td>
          <td>{{ $Student->nombreMama }}</td>
          <td>{{ $Student->documentoMama }}</td>
          <td>{{ $Student->telefonoMama }}</td>
          <td>{{ $Student->direccionMama }}</td>
          <td>{{ $Student->correoMama }}</td>
          <td>{{ $Student->nombrePapa }}</td>
          <td>{{ $Student->documentoPapa }}</td>
          <td>{{ $Student->telefonoPapa }}</td>
          <td>{{ $Student->direccionPapa }}</td>
          <td>{{ $Student->correoPapa }}</td>
          <td>{{ $Student->enfermedades }}</td>
          <td>{{ $Student->medicamento }}</td>
          <td>{{ $Student->lesion }}</td>
          <td>{{ $Student->Cirugia }}</td>
          <td>{{ $Student->impedimento }}</td>
          <td>{{ $Student->lesionOM }}</td>
          <td>{{ $Student->balance }}</td>
      </tr>
      @endforeach
  </tbody>
</table>
