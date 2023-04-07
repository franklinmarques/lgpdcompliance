<?php

namespace App\Enums;

enum AffirmationNegationEnum: int
{
    use EnumLabelsTrait;

    case SIM = 1;
    case NAO = 0;

    public function label(): string
    {
        return match ($this) {
            self::SIM => 'Sim',
            self::NAO => 'Não',
        };
    }
}
