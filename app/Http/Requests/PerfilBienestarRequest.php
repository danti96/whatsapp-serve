<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PerfilBienestarRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // permitir a todos (ajusta según autenticación)
    }

    public function rules(): array
    {
        return [
            'nombres' => 'required|string|max:120',
            'apellidos' => 'required|string|max:120',
            'edad' => 'nullable|integer|min:10|max:100',
            'fecha_nacimiento' => 'nullable|date',
            'genero' => 'nullable|in:masculino,femenino,otro,prefiero_no_decir',
            'carrera_programa' => 'nullable|string|max:150',
            'estado_emocional_actual' => 'nullable|string|max:150',
            'situaciones_afectan' => 'nullable|string',
            'tipo_apoyo' => 'nullable|string|max:150',
        ];
    }
}
