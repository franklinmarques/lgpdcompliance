<?php

namespace App\Enums;

enum UserTypeEnum: string
{
    case ADMINISTRADOR = 'administrador';
    case EMPRESA = 'empresa';
    case FUNCIONARIO = 'funcionario';
    case SELECIONADOR = 'selecionador';

    public function label(): string
    {
        return match ($this) {
            self::ADMINISTRADOR => 'Administrador(a)',
            self::EMPRESA => 'Empresa',
            self::FUNCIONARIO => 'Funcionário(a)',
            self::SELECIONADOR => 'Selecionador(a)',
        };
    }
}
