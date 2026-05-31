<?php

namespace App\Models;

use App\Enums\CertificateType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    use HasFactory;

    protected $table = 'certificados';

    protected $fillable = [
        'matricula_id',
        'codigo',
        'fecha_emision',
        'fecha_vencimiento',
        'tipo',
        'notas',
        'pdf_ruta',
    ];

    protected function casts(): array
    {
        return [
            'fecha_emision' => 'date',
            'fecha_vencimiento' => 'date',
            'tipo' => CertificateType::class,
        ];
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class, 'matricula_id');
    }

    public function student(): BelongsTo
    {
        return $this->enrollment->student();
    }

    public function getVerificationUrl(): string
    {
        return url("/verificar-certificado/{$this->codigo}");
    }
}
