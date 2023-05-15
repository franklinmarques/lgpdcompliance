<?php

namespace App\Enums;

enum TrainingProgramTypeEnum: string
{
    use EnumLabelsTrait;

    case TRAINING = 'Treinamento';
    case ATELIER = 'Oficina';
    case WORKSHOP = 'Workshop';
    case LECTURE = 'Palestra';
    case CASE_STUDY = 'Estudo de caso';
}
