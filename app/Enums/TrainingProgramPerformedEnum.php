<?php

namespace App\Enums;

enum TrainingProgramPerformedEnum: string
{
    use EnumLabelsTrait;
    
    case YES = 'Sim';
    case NO = 'Não';
    case PARTIALLY = 'Parcialmente';
}
