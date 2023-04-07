<?php

namespace App\Enums;

enum UserRecruitmentMaritalStatusEnum: int
{
    case SOLTEIRO = 1;
    case CASADO = 2;
    case DESQUITADO = 3;
    case DIVORCIADO = 4;
    case VIUVO = 5;
    case OUTRO = 6;

    public function label(): string
    {
        return match ($this) {
            self::SOLTEIRO => 'Solteiro(a)',
            self::CASADO => 'Casado(a)',
            self::DESQUITADO => 'Desquitado(a)',
            self::DIVORCIADO => 'Divorciado(a)',
            self::VIUVO => 'Viúvo(a)',
            self::OUTRO => 'Outro',
        };
    }
}
