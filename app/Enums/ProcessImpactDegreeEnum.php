<?php

namespace App\Enums;

enum ProcessImpactDegreeEnum: string
{
    use EnumLabelsTrait;

    case LOW = 'Baixo';
    case MIDDLE = 'Médio';
    case HIGH = 'Elevado';
}
