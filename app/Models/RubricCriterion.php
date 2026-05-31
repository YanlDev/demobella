<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RubricCriterion extends Model
{
    use HasFactory;

    protected $table = 'criterios_rubrica';

    protected $fillable = [
        'rubrica_id',
        'nombre',
        'puntaje_max',
        'peso',
        'orden',
    ];

    protected function casts(): array
    {
        return [
            'puntaje_max' => 'decimal:2',
            'peso' => 'decimal:2',
            'orden' => 'integer',
        ];
    }

    public function rubric(): BelongsTo
    {
        return $this->belongsTo(Rubric::class, 'rubrica_id');
    }
}
