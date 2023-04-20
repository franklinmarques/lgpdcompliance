<?php

namespace App\Enums;

enum ComplianceRiskStatusEnum: string
{
    use EnumLabelsTrait;

    case PENDING_CORRECTION = 'Correção pendente';
    case PENDING_MITIGATION = 'Mitigação pendente';
    case APPLIED_CORRECTION = 'Correção aplicada';
    case APPLIED_MITIGATION = 'Mitigação aplicada';
}
