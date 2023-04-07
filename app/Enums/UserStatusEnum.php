<?php

namespace App\Enums;

enum UserStatusEnum: int
{
    use EnumLabelsTrait;

    case ATIVO = 1;
    case INATIVO = 2;
    case EM_EXPERIENCIA = 3;
    case EM_DESLIGAMENTO = 4;
    case DESLIGADO = 5;
    case AFASTADO_MATERNIDADE = 6;
    case AFASTADO_APOSENTADORIA = 7;
    case AFASTADO_INSS = 8;
    case AFASTADO_ACIDENTE = 9;
    case DESISTIU_VAGA = 10;
    case AFASTADO_ATESTADO = 11;
    case ATIVAR = 12;
    case DISTRATO_TEMPORARIO = 13;
    case DISTRATO = 14;

    public function label(): string
    {
        return match ($this) {
            self::ATIVO => 'Ativo(a)',
            self::INATIVO => 'Inativo(a)',
            self::EM_EXPERIENCIA => 'Em experiência',
            self::EM_DESLIGAMENTO => 'Em desligamento',
            self::DESLIGADO => 'Desligado(a)',
            self::AFASTADO_MATERNIDADE => 'Afastado(a) maternidade',
            self::AFASTADO_APOSENTADORIA => 'Afastado(a) aposentadoria',
            self::AFASTADO_INSS => 'Afastado(a) INSS',
            self::AFASTADO_ACIDENTE => 'Afastado(a) acidente',
            self::DESISTIU_VAGA => 'Desistiu da vaga',
            self::AFASTADO_ATESTADO => 'Afastado(a) por atestado',
            self::ATIVAR => 'Ativar',
            self::DISTRATO_TEMPORARIO => 'Distrato temporário',
            self::DISTRATO => 'Distrato',
        };
    }
}
