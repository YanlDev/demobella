<?php

namespace App\Enums;

enum CertificateType: string
{
    case PARTICIPATION = 'participacion';
    case APPROVAL = 'aprobacion';
    case EXCELLENCE = 'excelencia';
}
