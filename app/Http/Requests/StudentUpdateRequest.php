<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['admin', 'recepcionista']) ?? false;
    }

    public function rules(): array
    {
        return [
            'dni' => ['required', 'string', 'max:20', Rule::unique('estudiantes', 'dni')->ignore($this->route('student'))],
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'celular' => ['required', 'string', 'max:20'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'fecha_nacimiento' => ['nullable', 'date', 'before:today'],
            'foto' => ['nullable', 'string', 'max:255'],
            'apoderado_nombre' => ['nullable', 'string', 'max:100'],
            'apoderado_celular' => ['nullable', 'string', 'max:20'],
            'observaciones' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'dni.unique' => 'Este DNI ya esta registrado.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
        ];
    }
}
