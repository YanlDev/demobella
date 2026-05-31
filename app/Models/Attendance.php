<?php

namespace App\Models;

use App\Enums\AttendanceStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'asistencias';

    protected $fillable = [
        'sesion_id',
        'estudiante_id',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'estado' => AttendanceStatus::class,
        ];
    }

    public function classSession(): BelongsTo
    {
        return $this->belongsTo(ClassSession::class, 'sesion_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'estudiante_id');
    }

    public function isPresent(): bool
    {
        return $this->estado === AttendanceStatus::PRESENTE;
    }

    public function isLate(): bool
    {
        return $this->estado === AttendanceStatus::TARDANZA;
    }

    public function isAbsent(): bool
    {
        return $this->estado === AttendanceStatus::FALTA;
    }
}
