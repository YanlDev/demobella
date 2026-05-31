<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnrollmentStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['admin', 'recepcionista']) ?? false;
    }

    public function rules(): array
    {
        return [
            'estudiante_id' => ['required', 'exists:estudiantes,id'],
            'grupo_id' => ['required', 'exists:grupos,id'],
            'precio_acordado' => ['required', 'numeric', 'min:0'],
        ];
    }
}
