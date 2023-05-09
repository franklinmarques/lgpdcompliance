<?php

namespace App\Enums;

enum CommiteeTypeEnum: string
{
    use EnumLabelsTrait;

    case COMPLIANCE = 'Compliance';
    case SGSI = 'SGSI';
}
