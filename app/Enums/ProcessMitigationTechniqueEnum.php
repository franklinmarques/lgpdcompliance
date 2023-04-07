<?php

namespace App\Enums;

enum ProcessMitigationTechniqueEnum: string
{
    use EnumLabelsTrait;

    case MINIMIZATION = 'Minimização';
    case ANONYMIZATION = 'Anonimização';
    case BOTH = 'Ambas';
}
