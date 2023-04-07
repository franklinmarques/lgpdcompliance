<?php

namespace App\Enums;

enum ProcessActionTypeEnum: string
{
    use EnumLabelsTrait;

    case QUERY = 'Consulta';
    case EXCLUSION = 'Exclusão';
    case BOTH = 'Ambos';
}
