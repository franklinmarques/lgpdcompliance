<?php

namespace App\Enums;

enum ResponsibilityMatrixClassificationEnum: string
{
    use EnumLabelsTrait;

    case REQUIRED = 'Obrigatória';
    case COMPLEMENTARY = 'Complementar';
}
