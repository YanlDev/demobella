<?php

namespace App\Enums;

enum GroupStatus: string
{
    case INSCRIPCION = 'inscripcion';
    case EN_CURSO = 'en_curso';
    case FINALIZADO = 'finalizado';
    case CANCELADO = 'cancelado';
}
