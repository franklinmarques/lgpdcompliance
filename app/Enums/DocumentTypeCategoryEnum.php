<?php

namespace App\Enums;

enum DocumentTypeCategoryEnum: string
{
    use EnumLabelsTrait;

    case COLABORATOR = 'Colaborador';
    case ORGANIZATION = 'Organização';
}
