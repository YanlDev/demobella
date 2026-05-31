<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GroupStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'curso_id' => ['required', 'exists:cursos,id'],
            'docente_id' => ['required', 'exists:docentes,id'],
            'codigo' => ['required', 'string', 'max:50', 'unique:grupos,codigo'],
            'aula' => ['required', 'string', 'max:50'],
            'cupos' => ['required', 'integer', 'min:1', 'max:100'],
            'horario' => ['required', 'string', 'max:100'],
            'fecha_inicio' => ['required', 'date', 'after_or_equal:today'],
            'fecha_fin' => ['required', 'date', 'after:fecha_inicio'],
            'sesiones_previstas' => ['required', 'integer', 'min:1'],
            'estado' => ['required', 'string', 'in:inscripcion,en_curso,finalizado,cancelado'],
            'observaciones' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'codigo.unique' => 'Este codigo de grupo ya existe.',
            'fecha_fin.after' => 'La fecha de fin debe ser posterior a la fecha de inicio.',
        ];
    }
}
