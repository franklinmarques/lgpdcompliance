<?php

namespace App\Enums;

enum UserAccessLevelEnum: int
{
    use EnumLabelsTrait;

    case ADMINISTRADOR = 1;
    case MULTIPLICADOR = 2;
    case GESTOR = 3;
    case COLABORADOR_CLT = 4;
    case CLIENTE_NIVEL_1 = 5;
    case SELECIONADOR = 6;
    case PRESIDENTE = 7;
    case GERENTE = 8;
    case COORDENADOR = 9;
    case SUPERVISOR = 10;
    case ENCARREGADO = 11;
    case LIDER = 12;
    case CUIDADOR_COMUNITARIO = 13;
    case COLABORADOR_PJ = 14;
    case REPRESENTANTE = 15;
    case COLABORADOR_MEI = 16;
    case VISTORIADOR = 17;
    case DIRETOR = 18;
    case SUPERVISOR_REQUISITANTE = 19;
    case COLABORADOR_ME = 20;
    case COLABORADOR_LTDA = 21;
    case AUTONOMO = 22;
    case FORNECEDOR = 23;
    case CLIENTE_NIVEL_2 = 24;
    case CLIENTE_NIVEL_0 = 25;

    public function label(): string
    {
        return match ($this) {
            self::ADMINISTRADOR => 'Administrador(a)',
            self::MULTIPLICADOR => 'Multiplicador(a)',
            self::GESTOR => 'Gestor(a)',
            self::COLABORADOR_CLT => 'Colaborador(a) CLT',
            self::CLIENTE_NIVEL_1 => 'Cliente nível 1',
            self::SELECIONADOR => 'Selecionador(a)',
            self::PRESIDENTE => 'Presidente',
            self::GERENTE => 'Gerente',
            self::COORDENADOR => 'Coordenador(a)',
            self::SUPERVISOR => 'Supervisor(a)',
            self::ENCARREGADO => 'Encarregado(a)',
            self::LIDER => 'Líder',
            self::CUIDADOR_COMUNITARIO => 'Cuidador(a) Comunitário(a)',
            self::COLABORADOR_PJ => 'Colaborador(a) PJ',
            self::REPRESENTANTE => 'Representante',
            self::COLABORADOR_MEI => 'Colaborador(a)',
            self::VISTORIADOR => 'Vistoriador(a)',
            self::DIRETOR => 'Diretor(a)',
            self::SUPERVISOR_REQUISITANTE => 'Supervisor(a) requisitante',
            self::COLABORADOR_ME => 'Colaborador(a) ME',
            self::COLABORADOR_LTDA => 'Colaborador(a) LTDA',
            self::AUTONOMO => 'Autônomo(a)',
            self::FORNECEDOR => 'Fornecedor(a)',
            self::CLIENTE_NIVEL_2 => 'Cliente nível 2',
            self::CLIENTE_NIVEL_0 => 'Cliente nível 0',
        };
    }
}
