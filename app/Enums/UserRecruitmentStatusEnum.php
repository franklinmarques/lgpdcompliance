<?php

namespace App\Enums;

enum UserRecruitmentStatusEnum: string
{
    case ATIVO = 'A';
    case EXCLUIDO = 'E';
    case FORMACAO_ACADEMICA_PENDENTE = 'F';
    case HISTORICO_PROFISSIONAL_PENDENTE = 'H';
    case OBJETIVO_PROFISSIONAL_PENDENTE = 'O';
    case DOCUMENTACAO_PENDENTE = 'D';

    public function label(): string
    {
        return match ($this) {
            self::ATIVO => 'Ativo',
            self::EXCLUIDO => 'Excluído',
            self::FORMACAO_ACADEMICA_PENDENTE => 'Formação acadêmica pendente',
            self::HISTORICO_PROFISSIONAL_PENDENTE => 'Histórico profissional pendente',
            self::OBJETIVO_PROFISSIONAL_PENDENTE => 'Objetivo profissional pendente',
            self::DOCUMENTACAO_PENDENTE => 'Documentação pendente',
        };
    }
}