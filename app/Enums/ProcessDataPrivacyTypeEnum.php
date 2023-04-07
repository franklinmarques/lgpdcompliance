<?php

namespace App\Enums;

enum ProcessDataPrivacyTypeEnum: string
{
    use EnumLabelsTrait;

    case PERSONAL = 'Pessoal';
    case SENSITIVE = 'Sensível';
    case BOTH = 'Ambos';
}
