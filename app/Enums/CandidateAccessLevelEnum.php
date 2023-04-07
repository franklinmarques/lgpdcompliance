<?php

namespace App\Enums;

enum CandidateAccessLevelEnum: string
{
    case CANDIDATO = 'C';

    public function label(): string
    {
        return match ($this) {
            self::CANDIDATO => 'Candidate(a)',
        };
    }
}
