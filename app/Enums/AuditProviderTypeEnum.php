<?php

namespace App\Enums;

enum AuditProviderTypeEnum: string
{
    use EnumLabelsTrait;
    
    case INTERNAL = 'Interno';
    case EXTERNAL = 'Externo';
}
