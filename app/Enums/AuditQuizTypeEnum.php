<?php

namespace App\Enums;

enum AuditQuizTypeEnum: string
{
    use EnumLabelsTrait;
    
    case FORM = 'Formulário';
    case PLATFORM = 'Plataforma';
}
