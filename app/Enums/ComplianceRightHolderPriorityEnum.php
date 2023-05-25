<?php

namespace App\Enums;

enum ComplianceRightHolderPriorityEnum: int
{
    use EnumLabelsTrait;

    case LOW = 1;
    case MID = 2;
    case HIGH = 3;

    public function label(): string
    {
        return match ($this) {
            self::LOW => 'Baixa',
            self::MID => 'Média',
            self::HIGH => 'Alta',
        };
    }
}
