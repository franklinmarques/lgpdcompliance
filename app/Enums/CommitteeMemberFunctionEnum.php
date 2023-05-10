<?php

namespace App\Enums;

enum CommitteeMemberFunctionEnum: int
{
    use EnumLabelsTrait;

    case DPO = 1;
    case RESPONSAVEL_AREA = 2;
    case RESPONSAVEL_TECNICO = 3;
    case RESPONSAVEL_JURIDICO = 4;
    case RESPONSAVEL_PROCESSO = 5;
    case GESTAO_ADMINISTRATIVA = 6;

    public function label(): string
    {
        return match ($this) {
            self::DPO => 'Dpo',
            self::RESPONSAVEL_AREA => 'Responsavel área',
            self::RESPONSAVEL_TECNICO => 'Responsavel técnico',
            self::RESPONSAVEL_JURIDICO => 'Responsavel jurídico',
            self::RESPONSAVEL_PROCESSO => 'Responsavel processo',
            self::GESTAO_ADMINISTRATIVA => 'Gestão administrativa',
        };
    }
}
