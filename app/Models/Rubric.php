<?php

namespace App\Models;

use App\Enums\RubricCreatorRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rubric extends Model
{
    use HasFactory;

    protected $table = 'rubricas';

    protected $fillable = [
        'curso_id',
        'nombre',
        'descripcion',
        'creado_por',
        'creado_por_rol',
        'aprobada',
        'activa',
    ];

    protected function casts(): array
    {
        return [
            'creado_por_rol' => RubricCreatorRole::class,
            'aprobada' => 'boolean',
            'activa' => 'boolean',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'curso_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function criteria(): HasMany
    {
        return $this->hasMany(RubricCriterion::class, 'rubrica_id')->orderBy('orden');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'rubrica_id');
    }

    public function isApproved(): bool
    {
        return $this->aprobada;
    }

    public function canBeUsed(): bool
    {
        return $this->aprobada && $this->activa;
    }

    public function hasEvaluations(): bool
    {
        return $this->evaluations()->exists();
    }

    public function buildSnapshot(): array
    {
        return [
            'rubrica_id' => $this->id,
            'rubrica_nombre' => $this->nombre,
            'criterios' => $this->criteria->map(fn ($c) => [
                'id' => $c->id,
                'nombre' => $c->nombre,
                'puntaje_max' => (float) $c->puntaje_max,
                'peso' => (float) $c->peso,
            ])->toArray(),
        ];
    }
}
