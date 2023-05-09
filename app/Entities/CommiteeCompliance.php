<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $titulo
 * @property string $tipo
 * @property Time $data_hora
 * @property string|null $classificacao
 * @property string|null $pauta
 * @property string|null $participantes
 * @property string|null $proximos_passos
 */
class CommiteeCompliance extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'titulo' => 'string',
        'tipo' => 'string',
        'data_hora' => 'datetime',
        'classificacao' => '?string',
        'pauta' => '?string',
        'participantes' => '?string',
        'proximos_passos' => '?string',
    ];
}
