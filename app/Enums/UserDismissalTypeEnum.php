<?php

namespace App\Enums;

enum UserDismissalTypeEnum: int
{
    case DEMISSAO_SEM_JUSTA_CAUSA = 1;
    case DEMISSAO_POR_JUSTA_CAUSA = 2;
    case PEDIDO_DEMISSAO = 3;
    case TERMINO_CONTRATO = 4;
    case RESCISAO_ANTECIPADA_EMPREGADO = 5;
    case RESCISAO_ANTECIPADA_EMPREGADOR = 6;
    case DESISTIU_VAGA = 7;
    case RESCISAO_ESTAGIARIO = 8;
    case RESCISAO_POR_ACORDO = 9;
    case DISTRATO_TEMPORARIO = 10;
    case DISTRATO = 11;
    case FALECIMENTO = 12;

    public function label(): string
    {
        return match ($this) {
            self::DEMISSAO_SEM_JUSTA_CAUSA => 'Demissão sem justa causa',
            self::DEMISSAO_POR_JUSTA_CAUSA => 'Demissão por justa causa',
            self::PEDIDO_DEMISSAO => 'Pedido de demissão',
            self::TERMINO_CONTRATO => 'Término do contrato',
            self::RESCISAO_ANTECIPADA_EMPREGADO => 'Rescisão antecipada pelo empregado',
            self::RESCISAO_ANTECIPADA_EMPREGADOR => 'Rescisão antecipada pelo empregador',
            self::DESISTIU_VAGA => 'Desistiu da vaga',
            self::RESCISAO_ESTAGIARIO => 'Rescisão estagiário',
            self::RESCISAO_POR_ACORDO => 'Rescisão por acordo',
            self::DISTRATO_TEMPORARIO => 'Distrato temporário',
            self::DISTRATO => 'Distrato',
            self::FALECIMENTO => 'Falecimento',
        };
    }
}
