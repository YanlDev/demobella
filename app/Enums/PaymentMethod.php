<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case EFECTIVO = 'efectivo';
    case TRANSFERENCIA = 'transferencia';
    case YAPE = 'yape';
    case PLIN = 'plin';
}
