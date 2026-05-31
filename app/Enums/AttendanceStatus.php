<?php

namespace App\Enums;

enum AttendanceStatus: string
{
    case PRESENTE = 'presente';
    case TARDANZA = 'tardanza';
    case FALTA = 'falta';
}
