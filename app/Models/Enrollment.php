<?php

namespace App\Models;

use App\Enums\EnrollmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    use HasFactory;

    protected $table = 'matriculas';

    protected $fillable = [
        'estudiante_id',
        'grupo_id',
        'precio_acordado',
        'estado',
        'fecha_inscripcion',
    ];

    protected function casts(): array
    {
        return [
            'estado' => EnrollmentStatus::class,
            'fecha_inscripcion' => 'date',
            'precio_acordado' => 'decimal:2',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'estudiante_id');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'grupo_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'matricula_id');
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'matricula_id');
    }

    public function totalPaid(): float
    {
        return (float) $this->payments()->sum('monto');
    }

    public function pendingBalance(): float
    {
        return (float) $this->precio_acordado - $this->totalPaid();
    }

    public function isFullyPaid(): bool
    {
        return $this->pendingBalance() <= 0;
    }

    public function isActive(): bool
    {
        return $this->estado === EnrollmentStatus::ACTIVO;
    }

    public function scopeActive($query)
    {
        return $query->where('estado', 'activo');
    }

    public function scopeRetirados($query)
    {
        return $query->where('estado', 'retirado');
    }

    public function scopeGraduados($query)
    {
        return $query->where('estado', 'graduado');
    }

    public function scopeWithPendingBalance($query)
    {
        return $query->whereHas('payments', function ($q) {
            // This needs a raw expression since saldo is calculated
        });
    }
}
