<?php

namespace App\Entities;

use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $descricao
 * @property int|null $ano
 * @property Time|null $data_hora
 * @property null|string $origem
 * @property null|string $departamento_responsavel
 * @property null|string $departamentos_afetados
 */
class ComplianceIncident extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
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
