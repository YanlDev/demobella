<?php

namespace App\Models;

use App\Enums\AttendanceStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeacherAttendance extends Model
{
    use HasFactory;

    protected $table = 'asistencias_docente';

    protected $fillable = [
        'docente_id',
        'sesion_id',
        'fecha',
        'estado',
        'hora_entrada',
        'hora_salida',
        'registrado_por',
    ];

    protected function casts(): array
    {
        return [
            'estado' => AttendanceStatus::class,
            'fecha' => 'date',
            'hora_entrada' => 'datetime:H:i',
            'hora_salida' => 'datetime:H:i',
        ];
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'docente_id');
    }

    public function classSession(): BelongsTo
    {
        return $this->belongsTo(ClassSession::class, 'sesion_id');
    }

    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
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
