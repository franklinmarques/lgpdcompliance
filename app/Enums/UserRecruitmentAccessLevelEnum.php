<?php

namespace App\Enums;

enum UserRecruitmentAccessLevelEnum: string
{
    case CANDIDATO_INTERNO = 'C';
    case CANDIDATO_EXTERNO = 'E';

    public function label(): string
    {
        return match ($this) {
            self::CANDIDATO_INTERNO => 'Candidate interno',
            self::CANDIDATO_EXTERNO => 'Candidate externo',
        };
    }
}
