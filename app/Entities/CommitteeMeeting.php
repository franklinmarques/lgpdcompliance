<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $titulo
 * @property string $tipo_comite
 * @property Time $data_hora
 * @property string|null $tipo_reuniao
 * @property string|null $ata
 * @property string|null $participantes
 * @property string|null $proximos_passos
 */
class CommitteeMeeting extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'titulo' => 'string',
        'tipo_comite' => 'string',
        'data_hora' => 'datetime',
        'tipo_reuniao' => '?string',
        'ata' => '?string',
        'participantes' => '?string',
        'proximos_passos' => '?string',
    ];
}
