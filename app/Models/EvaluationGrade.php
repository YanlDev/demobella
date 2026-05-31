<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluationGrade extends Model
{
    use HasFactory;

    protected $table = 'notas_evaluacion';

    protected $fillable = [
        'evaluacion_id',
        'estudiante_id',
        'criterio_snapshot_id',
        'nota',
        'observacion',
    ];

    protected function casts(): array
    {
        return [
            'nota' => 'decimal:2',
            'criterio_snapshot_id' => 'integer',
        ];
    }

    public function evaluation(): BelongsTo
    {
        return $this->belongsTo(Evaluation::class, 'evaluacion_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'estudiante_id');
    }

    public function getCriterionInSnapshot(): ?array
    {
        return $this->evaluation->getCriterioBySnapshotId($this->criterio_snapshot_id);
    }
}
