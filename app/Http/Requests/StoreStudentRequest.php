<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $clubId = $this->user()->is_super_admin
            ? $this->input('club_id')
            : $this->user()->club_id;

        return [
            'club_id' => 'nullable|exists:clubs,id',
            'Photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'Categoria' => 'required|string',
            'numero_deportivo' => [
                'nullable',
                'integer',
                'min:0',
                Rule::unique('students', 'numero_deportivo')
                    ->where(fn ($query) => $query->where('club_id', $clubId)),
            ],
            'fechaInscripcion' => 'required|date',
            'nomDeportista' => 'required|string|max:255',
            'numDocumento' => 'required|string|unique:students,numDocumento',
            'genero' => 'required|string',
            'PesoDeportista' => 'nullable|string',
            'EstaturaDeportista' => 'nullable|string',
            'RHDeportista' => 'nullable|string',
            'fechaNacimiento' => 'required|date',
            'Ciudad' => 'nullable|string',
            // 'Departamento' => 'nullable|string',
            // 'EPS' => 'nullable|string',
            // 'Colegio' => 'nullable|string',
            // 'Curso' => 'nullable|string',
            'numTelefonico' => 'required|string',
            'numTelefonicoUno' => 'nullable|string',
            'numTelefonicoDos' => 'nullable|string',
            'direccionDeportista' => 'nullable|string',
            'barrio' => 'nullable|string',
            'localidad' => 'nullable|string',
            'nombreMama' => 'nullable|string',
            'documentoMama' => 'nullable|string',
            'telefonoMama' => 'nullable|string',
            'direccionMama' => 'nullable|string',
            'correoMama' => 'nullable|email',
            'nombrePapa' => 'nullable|string',
            'documentoPapa' => 'nullable|string',
            'telefonoPapa' => 'nullable|string',
            'direccionPapa' => 'nullable|string',
            'correoPapa' => 'nullable|email',
            'enfermedades' => 'nullable|string',
            'medicamento' => 'nullable|string',
            'lesion' => 'nullable|string',
            'Cirugia' => 'nullable|string',
            'impedimento' => 'nullable|string',
            'lesionOM' => 'nullable|string',
            'becado' => 'sometimes|boolean',
        ];
    }
}
