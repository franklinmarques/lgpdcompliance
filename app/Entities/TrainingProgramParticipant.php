<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * @property int $id_programa_capacitacao
 * @property int $id_usuario
 */
class TrainingProgramParticipant extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [
        'id_programa_capacitacao' => 'int',
        'id_usuario' => 'int',
    ];
}
