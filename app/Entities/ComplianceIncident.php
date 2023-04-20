<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $descricao
 * @property int|null $ano
 * @property Time|null $data_hora
 * @property string|null $origem
 * @property string|null $departamento_responsavel
 * @property string|null $departamentos_afetados
 */
class ComplianceIncident extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'descricao' => 'string',
        'ano' => '?int',
        'data_hora' => '?datetime',
        'origem' => '?string',
        'departamento_responsavel' => '?string',
        'departamentos_afetados' => '?string',
    ];
}
