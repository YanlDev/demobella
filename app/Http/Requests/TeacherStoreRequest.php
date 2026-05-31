<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TeacherStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id', 'unique:docentes,user_id'],
            'especialidad' => ['required', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:500'],
            'experiencia' => ['nullable', 'string', 'max:1000'],
            'activo' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.unique' => 'Este usuario ya tiene un perfil de docente.',
        ];
    }
}
