<?php

namespace App\Enums;

enum CandidateStatusEnum: string
{
    use EnumLabelsTrait;

    case ATIVO = 'A';
    case EXCLUIDO = 'E';

    public function label(): string
    {
        return match ($this) {
            self::ATIVO => 'Ativo',
            self::EXCLUIDO => 'Excluído',
        };
    }
}
