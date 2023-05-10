<?php

namespace App\Enums;

enum CommitteeTypeEnum: string
{
    use EnumLabelsTrait;

    case COMPLIANCE = 'Compliance';
    case SGSI = 'SGSI';
}
