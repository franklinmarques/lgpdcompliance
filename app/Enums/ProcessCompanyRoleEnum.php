<?php

namespace App\Enums;

enum ProcessCompanyRoleEnum: string
{
    use EnumLabelsTrait;

    case CONTROLLER = 'Controlador';
    case OPERATOR = 'Operador';
    case CO_CONTROLLER = 'Co-controlador';
    case CO_OPERATOR = 'Co-operador';
}
