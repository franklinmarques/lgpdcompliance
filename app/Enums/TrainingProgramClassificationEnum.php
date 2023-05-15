<?php

namespace App\Enums;

enum TrainingProgramClassificationEnum: string
{
    use EnumLabelsTrait;
    
    case ONE_OFF_TRAINING = 'Treinamento pontual';
    case PROGRAM = 'Programa';
}
