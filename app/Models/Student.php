<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $table = 'estudiantes';

    protected $fillable = [
        'dni',
        'nombres',
        'apellidos',
        'celular',
        'direccion',
        'fecha_nacimiento',
        'foto',
        'apoderado_nombre',
        'apoderado_celular',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
        ];
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'estudiante_id');
    }

    public function fullName(): string
    {
        return "{$this->nombres} {$this->apellidos}";
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->whereRaw('LOWER(nombres) LIKE ?', ['%'.mb_strtolower($term).'%'])
                ->orWhereRaw('LOWER(apellidos) LIKE ?', ['%'.mb_strtolower($term).'%'])
                ->orWhere('dni', 'like', "%{$term}%");
        });
    }
}
