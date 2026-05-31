<?php

namespace App\Http\Requests;

use App\Enums\CertificateType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCertificateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['admin', 'recepcionista']);
    }

    public function rules(): array
    {
        return [
            'matricula_id' => ['required', 'exists:matriculas,id'],
            'tipo' => ['required', Rule::enum(CertificateType::class)],
            'notas' => ['nullable', 'string', 'max:500'],
            'fecha_vencimiento' => ['nullable', 'date', 'after:today'],
        ];
    }
}
