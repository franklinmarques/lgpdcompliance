<?php

namespace App\Enums;

enum InternalExternalType2Enum: string
{
    use EnumLabelsTrait;

    case EXTERNAL = 'Externa';
    case INTERNAL = 'Interna';
}
