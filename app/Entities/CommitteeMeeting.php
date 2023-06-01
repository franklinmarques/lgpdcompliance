<?php

namespace App\Entities;

use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $titulo
 * @property string $tipo_comite
 * @property Time $data_hora
 * @property null|string $tipo_reuniao
 * @property null|string $ata
 * @property null|string $participantes
 * @property null|string $proximos_passos
 */
class CommitteeMeeting extends AbstractEntity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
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
