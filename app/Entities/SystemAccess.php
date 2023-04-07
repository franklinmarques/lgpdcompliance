<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property Time $data_acesso
 * @property Time|null $data_atualizacao
 * @property Time|null $data_saida
 * @property string|null $tipo
 * @property string|null $endereco_ip
 * @property string|null $agente_usuario
 * @property string|null $id_sessao
 */
class SystemAccess extends Entity
{
    protected $dates = ['data_acesso', 'data_atualizacao', 'data_saida'];
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'tipo' => '?string',
        'endereco_ip' => '?string',
        'agente_usuario' => '?string',
        'id_sessao' => '?string',
    ];
}
