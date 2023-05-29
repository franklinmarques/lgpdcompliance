<?php

namespace App\Enums;

enum ActiveInactiveStatusEnum: int
{
    use EnumLabelsTrait;

    case ATIVO = 1;
    case INATIVO = 0;

    public function label(): string
    {
        return match ($this) {
            self::ATIVO => 'Ativo',
            self::INATIVO => 'Inativo',
        };
    }
}
