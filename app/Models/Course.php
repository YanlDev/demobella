<?php

namespace App\Models;

use App\Enums\CourseStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory;

    protected $table = 'cursos';

    protected $fillable = [
        'nombre',
        'slug',
        'duracion_horas',
        'precio_base',
        'descripcion',
        'nota_minima_aprobatoria',
        'visible_en_web',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'estado' => CourseStatus::class,
            'nota_minima_aprobatoria' => 'decimal:2',
            'precio_base' => 'decimal:2',
            'visible_en_web' => 'boolean',
        ];
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class, 'curso_id')->orderBy('orden');
    }

    public function groups(): HasMany
    {
        return $this->hasMany(Group::class, 'curso_id');
    }

    public function rubrics(): HasMany
    {
        return $this->hasMany(Rubric::class, 'curso_id');
    }

    protected static function booted(): void
    {
        static::creating(function (Course $course) {
            if (empty($course->slug)) {
                $course->slug = Str::slug($course->nombre);
            }
        });
    }

    public function isActivo(): bool
    {
        return $this->estado === CourseStatus::ACTIVO;
    }

    public function scopeActivos($query)
    {
        return $query->where('estado', CourseStatus::ACTIVO->value);
    }

    public function scopeVisiblesEnWeb($query)
    {
        return $query->where('visible_en_web', true)->where('estado', CourseStatus::ACTIVO->value);
    }
}
