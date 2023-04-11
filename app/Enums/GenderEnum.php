<?php

namespace App\Enums;

enum GenderEnum: string
{
    use EnumLabelsTrait;

    case MASCULINO = 'M';
    case FEMININO = 'F';

    public function label(): string
    {
        return match ($this) {
            self::MASCULINO => 'Masculino',
            self::FEMININO => 'Feminino',
        };
    }
}
