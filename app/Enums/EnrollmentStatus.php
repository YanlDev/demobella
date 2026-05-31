<?php

namespace App\Enums;

enum EnrollmentStatus: string
{
    case ACTIVO = 'activo';
    case RETIRADO = 'retirado';
    case GRADUADO = 'graduado';
}
