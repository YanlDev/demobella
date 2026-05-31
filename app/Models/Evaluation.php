<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evaluation extends Model
{
    use HasFactory;

    protected $table = 'evaluaciones';

    protected $fillable = [
        'grupo_id',
        'rubrica_id',
        'rubrica_snapshot',
        'fecha',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'rubrica_snapshot' => 'array',
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'grupo_id');
    }

    public function rubric(): BelongsTo
    {
        return $this->belongsTo(Rubric::class, 'rubrica_id');
    }

    public function grades(): HasMany
    {
        return $this->hasMany(EvaluationGrade::class, 'evaluacion_id');
    }

    public function getCriteriaAttribute(): array
    {
        return $this->rubrica_snapshot['criterios'] ?? [];
    }

    public function getCriterioBySnapshotId(int $snapshotId): ?array
    {
        $criterios = collect($this->criteria);

        return $criterios->firstWhere('id', $snapshotId);
    }
}
