<?php

namespace App\Enums;

enum ComplianceThreatRiskResponseEnum: string
{
    use EnumLabelsTrait;

    case MITIGATE = 'Mitigar';
    case NOT_MITIGATE = 'Não mitigar';
}
