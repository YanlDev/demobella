<?php

namespace App\Models;

use App\Enums\GroupStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{
    use HasFactory;

    protected $table = 'grupos';

    protected $fillable = [
        'curso_id',
        'docente_id',
        'codigo',
        'aula',
        'cupos',
        'horario',
        'fecha_inicio',
        'fecha_fin',
        'sesiones_previstas',
        'estado',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'estado' => GroupStatus::class,
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
            'cupos' => 'integer',
            'sesiones_previstas' => 'integer',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'curso_id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'docente_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'grupo_id');
    }

    public function classSessions(): HasMany
    {
        return $this->hasMany(ClassSession::class, 'grupo_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'grupo_id');
    }

    public function activeEnrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'grupo_id')
            ->where('estado', '!=', 'retirado');
    }

    public function enrolledCount(): int
    {
        return $this->activeEnrollments()->count();
    }

    public function hasAvailableSlots(): bool
    {
        return $this->enrolledCount() < $this->cupos;
    }

    public function scopeActivos($query)
    {
        return $query->where('estado', '!=', GroupStatus::CANCELADO->value);
    }

    public function scopeEnCurso($query)
    {
        return $query->where('estado', GroupStatus::EN_CURSO->value);
    }

    public function scopeAbiertos($query)
    {
        return $query->whereIn('estado', [GroupStatus::INSCRIPCION->value, GroupStatus::EN_CURSO->value]);
    }

    public function isFull(): bool
    {
        return ! $this->hasAvailableSlots();
    }
}
