<?php

namespace App\Enums;

enum InternalExternalType1Enum: string
{
    use EnumLabelsTrait;
    
    case INTERNAL = 'Interno';
    case EXTERNAL = 'Externo';
}
