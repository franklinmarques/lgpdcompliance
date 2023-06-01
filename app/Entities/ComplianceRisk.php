<?php

namespace App\Entities;

use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $titulo
 * @property int|null $ano
 * @property Time|null $data_hora
 * @property null|string $identidade_risco
 * @property null|string $identidade_ameaca
 */
class ComplianceRisk extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'titulo' => 'string',
        'ano' => '?int',
        'data_hora' => '?datetime',
        'identidade_risco' => '?string',
        'identidade_ameaca' => '?string',
    ];
}
