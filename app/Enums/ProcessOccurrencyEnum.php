<?php

namespace App\Enums;

enum ProcessOccurrencyEnum: string
{
    use EnumLabelsTrait;

    case LOW = 'Baixa';
    case MIDDLE = 'Média';
    case HIGH = 'Elevada';
}
