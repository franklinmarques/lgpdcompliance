<?php

namespace App\Enums;

enum ComplianceRightHolderStatusEnum: int
{
    use EnumLabelsTrait;

    case NEW = 1;
    case PENDING = 2;
    case LISTEN = 3;

    public function label(): string
    {
        return match ($this) {
            self::NEW => 'Nova',
            self::PENDING => 'Pendente',
            self::LISTEN => 'Atendida',
        };
    }
}
