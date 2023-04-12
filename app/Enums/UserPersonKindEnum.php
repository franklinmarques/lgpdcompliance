<?php

namespace App\Enums;

enum UserPersonKindEnum: string
{
    use EnumLabelsTrait;

    case PESSOA_FISICA = 'F';
    case PESSOA_JURIDICA = 'J';

    public function label(): string
    {
        return match ($this) {
            self::PESSOA_FISICA => 'Pessoa física',
            self::PESSOA_JURIDICA => 'Pessoa jurídica',
        };
    }
}
