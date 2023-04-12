<?php

namespace App\Enums;

enum UserBankAccountTypeEnum: string
{
    use EnumLabelsTrait;

    case CONTA_CORRENTE = 'C';
    case CONTA_POUPANCA = 'P';

    public function label(): string
    {
        return match ($this) {
            self::CONTA_CORRENTE => 'Conta corrente',
            self::CONTA_POUPANCA => 'Conta poupança',
        };
    }
}
