<?php

namespace App\Enums;

enum TrainingProgramTypeEnum: string
{
    use EnumLabelsTrait;

    case AWARENESS = 'Sensibilização';
    case TRAINING = 'Capacitação';
}
