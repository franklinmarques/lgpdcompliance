<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * 
 * @property int $id_matriz_responsabilidade',
 * @property int $id_usuario',
 * @property int $responsavel',
 * @property int $aprovador_autoridade',
 * @property int $consultado',
 * @property int $informado',
 * @property int $suporte',
 */
class ResponsibilityMatrixAssignment extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [
        'id_matriz_responsabilidade' => 'int',
        'id_usuario' => 'int',
        'responsavel' => 'int',
        'aprovador_autoridade' => 'int',
        'consultado' => 'int',
        'informado' => 'int',
        'suporte' => 'int',
    ];
}
