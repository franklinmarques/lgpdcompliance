<?php

namespace App\Enums;

enum ProcessInputOutputEnum: string
{
    use EnumLabelsTrait;

    case INPUT = 'Entrada';
    case OUTPUT = 'Saída';
    case BOTH = 'Ambos';
}
