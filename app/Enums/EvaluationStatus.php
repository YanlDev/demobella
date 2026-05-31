<?php

namespace App\Enums;

enum EvaluationStatus: string
{
    case PENDIENTE = 'pendiente';
    case COMPLETADA = 'completada';
    case CERRADA = 'cerrada';
}
