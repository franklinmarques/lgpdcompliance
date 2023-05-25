<?php

namespace App\Enums;

enum ComplianceRightHolderImpactEnum: int
{
    use EnumLabelsTrait;

    case LOW = 1;
    case MID = 2;
    case HIGH = 3;

    public function label(): string
    {
        return match ($this) {
            self::LOW => 'Baixo',
            self::MID => 'Médio',
            self::HIGH => 'Alto',
        };
    }
}
